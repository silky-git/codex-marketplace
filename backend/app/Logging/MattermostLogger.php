<?php

namespace App\Logging;

use Throwable;
use Monolog\Logger;
use Illuminate\Support\Facades\Http;
use Monolog\Handler\AbstractProcessingHandler;

class MattermostLogger
{
    public function __invoke(array $config)
    {
        $logger = new Logger('mattermost');

        $logger->pushHandler(new class($config['url']) extends AbstractProcessingHandler {
            protected string $webhookUrl;

            public function __construct(string $webhookUrl)
            {
                parent::__construct();
                $this->webhookUrl = $webhookUrl;
            }

            protected function write(array $record): void
            {
                $exception = $record['context']['exception'] ?? null;

                // Build stack trace and details
                $trace = 'N/A';
                $file = '-';
                $line = '-';
                $exceptionClass = '-';

                if ($exception instanceof Throwable) {
                    $trace = substr($exception->getTraceAsString(), 0, 3900);
                    $file = $exception->getFile();
                    $line = $exception->getLine();
                    $exceptionClass = get_class($exception);
                }

                $color = $this->getColor($record['level_name']);

                // Start fields with defaults
                $fields = [
                    ['title' => 'Exception', 'value' => "`$exceptionClass`", 'short' => true],
                    ['title' => 'Environment', 'value' => "`" . app()->environment() . "`", 'short' => true],
                    ['title' => 'User ID', 'value' => "`" . (optional(auth()->user())->id ?? 'Guest') . "`", 'short' => true],
                    ['title' => 'URL', 'value' => "`" . (request()->fullUrl() ?? '-') . "`", 'short' => false],
                    ['title' => 'File', 'value' => "`$file`", 'short' => true],
                    ['title' => 'Line', 'value' => "`$line`", 'short' => true],
                ];

                // Append context parameters (excluding exception itself)
                foreach ($record['context'] as $key => $value) {
                    if ($key === 'exception') {
                        continue;
                    }

                    $displayValue = is_scalar($value) || $value === null
                        ? (string) $value
                        : json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                    $fields[] = [
                        'title' => ucfirst(str_replace('_', ' ', $key)),
                        'value' => "`{$displayValue}`",
                        'short' => true,
                    ];
                }

                $message = [
                    'username' => 'Laravel Logger',
                    'attachments' => [[
                        'fallback' => '',
                        'color' => $color,
                        'pretext' => '**Laravel Exception Notification**',
                        'author_name' => config('app.name'),
                        'title' => ":rotating_light: *" . strtoupper($record['level_name']) . "* - {$record['message']}",
                        'fields' => $fields,
                        'text' => "**Stack Trace:**\n```$trace```",
                        'footer' => 'System Base URL: ' . url('/'),
                        'ts' => now()->timestamp,
                    ]]
                ];

                Http::post($this->webhookUrl, $message);
            }


            protected function getColor(string $level): string
            {
                return match (strtolower($level)) {
                    'debug'     => '#90A4AE',
                    'info'      => '#2196F3',
                    'notice'    => '#4CAF50',
                    'warning'   => '#FFC107',
                    'error'     => '#E53935',
                    'critical'  => '#D32F2F',
                    'alert'     => '#C62828',
                    'emergency' => '#B71C1C',
                    default     => '#607D8B',
                };
            }
        });

        return $logger;
    }
}
