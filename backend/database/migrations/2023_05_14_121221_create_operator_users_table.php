<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('operator_users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('username');
            $table->string('email');
            $table->string('password');
            $table->rememberToken();
            $table->timestamp('last_logged_in_at')->nullable();
            $table->string('locale')->default(config('app.locale'));
            $table->string('landing_page')->default("kpi.dashboard.index");
            $table->boolean('enabled')->default(1);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['email', 'username']);
            
        });

        // Insert test user
        DB::table('operator_users')->insert(
            [
                'name' => 'Hewar Group',
                'username' => 'username',
                'email' => 'username@silkysys.com',
                'password' => Hash::make('123456'),
                'locale' => 'en-GB',
                'enabled' => '1',
            ]
        );
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('operator_users');
    }
};