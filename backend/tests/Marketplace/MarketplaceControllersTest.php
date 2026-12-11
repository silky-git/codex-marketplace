<?php

namespace Tests\Marketplace;

use Illuminate\Config\Repository;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Foundation\Application;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Http;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory as Validator;
use Modules\Marketplace\Http\Controllers\Api\V2\BuyerRfqController;
use Modules\Marketplace\Http\Controllers\Api\V2\NexusLaunchController;
use Modules\Marketplace\Http\Controllers\Api\V2\NexusOrderController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

class MarketplaceControllersTest extends TestCase
{
    private $app;
    private $db;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app = new Application(sys_get_temp_dir());
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication($this->app);
        $this->app->instance('config', new Repository([
            'nexus' => ['origin' => 'https://nexus.example.test', 'company_keys' => [14 => 'test-company-key']],
        ]));
        $http = new HttpFactory();
        $this->app->instance(HttpFactory::class, $http);
        $manager = new Manager($this->app);
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->app->instance('db', $manager->getDatabaseManager());
        $this->db = $manager->getConnection();
        $this->app->instance('db.schema', $this->db->getSchemaBuilder());
        $this->app['config']->set('nexus.inboxes', [14 => ['org_id' => 'qa-org','secret' => str_repeat('x',48)]]);
        $migration = require __DIR__ . '/../../modules/Marketplace/Database/Migrations/2026_12_10_000001_create_nexus_order_inbox.php';
        $migration->up();
        $this->db->statement('CREATE TABLE contacts (id INTEGER PRIMARY KEY, email TEXT, deleted_at TEXT)');
        $this->db->statement('CREATE TABLE documents (id INTEGER PRIMARY KEY, company_id INTEGER, document_number TEXT, contact_id INTEGER, type TEXT, status TEXT, issued_at TEXT, due_at TEXT, created_at TEXT, updated_at TEXT, deleted_at TEXT)');
        $validator = new Validator(new Translator(new ArrayLoader(), 'en'));
        Request::macro('validate', function ($rules) use ($validator) {
            return $validator->make($this->all(), $rules)->validate();
        });
    }

    private function request(array $input = [], bool $authenticated = true)
    {
        $request = Request::create('/14/api/marketplace', 'GET', $input);
        $user = new class {
            public $email = 'buyer@example.test';
            public function companies() { return $this; }
            public function whereKey($id) {
                return new class ($id) {
                    private $id;
                    public function __construct($id) { $this->id = $id; }
                    public function exists() { return (string) $this->id === '14'; }
                };
            }
        };
        $request->setUserResolver(fn () => $authenticated ? $user : null);
        return $request;
    }

    public function test_launch_uses_session_email_and_company_key(): void
    {
        $ticket = str_repeat('a', 43);
        Http::fake(['nexus.example.test/*' => Http::response(['ticket' => $ticket, 'form_action' => 'https://nexus.example.test/session/launch'])]);
        $response = (new NexusLaunchController())($this->request(['email' => 'other@example.test', 'company_id' => 99]), 14);
        $this->assertSame($ticket, $response->getData(true)['data']['ticket']);
        $this->assertStringContainsString('no-store', $response->headers->get('cache-control'));
        Http::assertSent(fn ($r) => $r->hasHeader('Authorization', 'Bearer test-company-key') && $r['email'] === 'buyer@example.test');
    }

    /** @dataProvider rejectedCases */
    public function test_rejects_launches($company, $signedIn, $upstream, $expected): void
    {
        Http::fake(['*' => Http::response(['ticket' => 'invalid', 'form_action' => 'https://unexpected.example.test/'], $upstream)]);
        try {
            (new NexusLaunchController())($this->request([], $signedIn), $company);
            $this->fail('Launch should fail');
        } catch (HttpException $e) {
            $this->assertSame($expected, $e->getStatusCode());
        }
    }

    public static function rejectedCases(): array
    {
        return [[99, true, 200, 403], [14, false, 200, 401], [14, true, 404, 403], [14, true, 200, 503], [14, true, 500, 503]];
    }

    private function seedRequests(): void
    {
        $this->db->table('contacts')->insert([['id' => 1, 'email' => 'buyer@example.test'], ['id' => 2, 'email' => 'other@example.test']]);
        for ($i = 1; $i <= 24; $i++) {
            $this->db->table('documents')->insert([
                'id' => $i, 'company_id' => 100, 'document_number' => sprintf('EST-%03d', $i),
                'contact_id' => $i === 24 ? 2 : 1, 'type' => 'estimate', 'status' => 'draft',
                'due_at' => $i <= 2 ? '2000-01-01' : '2099-01-01',
                'updated_at' => '2026-01-01', 'deleted_at' => $i === 23 ? '2026-02-01' : null,
            ]);
        }
    }

    public function test_counts_include_all_matching_pages_and_exclude_other_buyers(): void
    {
        $this->seedRequests();
        $response = (new BuyerRfqController())($this->request(), 14)->getData(true);
        $this->assertCount(12, $response['data']);
        $this->assertSame(22, $response['meta']['total']);
        $this->assertEquals(['draft' => 20, 'expired' => 2], $response['counts']);
        $this->assertSame('RFQ-022', $response['data'][0]['document_number']);
        $second = (new BuyerRfqController())($this->request(['page'=>2]),14)->getData(true);
        $this->assertCount(10, $second['data']);
        $this->assertEmpty(array_intersect(array_column($response['data'],'id'),array_column($second['data'],'id')));
    }

    public function test_filters_share_the_same_population_as_the_kpis(): void
    {
        $this->seedRequests();
        $controller = new BuyerRfqController();
        $expired = $controller($this->request(['status'=>'expired']),14)->getData(true);
        $this->assertSame(2,$expired['meta']['total']);
        $match = $controller($this->request(['search'=>'RFQ-020']),14)->getData(true);
        $this->assertSame(1,$match['meta']['total']);
        foreach (['RFQ-024', '%', '_'] as $term) {
            $this->assertSame(0,$controller($this->request(['search'=>$term]),14)->getData(true)['meta']['total']);
        }
    }

    private function delivery($event, $stamp = null, $secret = null)
    {
        $stamp = (string) ($stamp ?? time());
        $body = json_encode($event, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return Request::create('/api/marketplace/nexus/events/14','POST',[],[],[],[
            'HTTP_X_NEXUS_TIME' => $stamp,
            'HTTP_X_NEXUS_SIGNATURE' => hash_hmac('sha256',$stamp . '.' . $body, $secret ?? str_repeat('x',48)),
            'CONTENT_TYPE' => 'application/json',
        ],$body);
    }

    public function test_signed_node_events_reconcile_once_and_are_visible_to_the_company(): void
    {
        $controller = new NexusOrderController();
        $events = json_decode(file_get_contents(__DIR__.'/network-events.json'));
        foreach ($events as $event) {
            for ($attempt = 0; $attempt < 2; $attempt++) {
                $ack = $controller->receive($this->delivery($event),14);
                $this->assertSame(['accepted'=>true,'digest'=>$event->digest],$ack->getData(true));
            }
        }
        $orders = $controller->index($this->request(),14)->getData(true);
        $this->assertSame(1,$orders['meta']['total']);
        $row = $orders['data'][0];
        $this->assertEquals([10,6,5,4],[$row['quantity'],$row['dispatched'],$row['received'],$row['released']]);
        $this->assertSame(4,$this->db->table('nexus_inbox_events')->count());
    }

    public function test_invalid_signature_and_out_of_order_receipts_leave_the_inbox_retryable(): void
    {
        $controller = new NexusOrderController();
        $events = json_decode(file_get_contents(__DIR__.'/network-events.json'));
        foreach ([
            [$this->delivery($events[0],1000000000),401],
            [$this->delivery($events[0],null,'wrong'),401],
            [$this->delivery($events[2]),409],
        ] as [$request,$expected]) {
            try {
                $controller->receive($request,14);
                $this->fail('The inbox should reject the delivery.');
            } catch (HttpException $e) {
                $this->assertSame($expected,$e->getStatusCode());
            }
        }
        $this->assertSame(0,$this->db->table('nexus_inbox_events')->count());
        $events[0]->payload->price = 1;
        try {
            $controller->receive($this->delivery($events[0]),14);
            $this->fail('An altered digest must be rejected');
        } catch (HttpException $e) {
            $this->assertSame(409,$e->getStatusCode());
        }
    }
}
