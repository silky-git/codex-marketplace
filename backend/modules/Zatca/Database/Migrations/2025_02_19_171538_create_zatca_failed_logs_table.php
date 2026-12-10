<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('zatca_failed_logs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('document_id')->nullable(); // Removed foreign key constraint
            $table->string('document_type')->nullable();
            $table->bigInteger('company_id')->nullable(); // Removed foreign key constraint
            $table->text('error_message');
            $table->string('error_code')->nullable();
            $table->text('log')->nullable();
            $table->enum('status', ['pending', 'failed', 'resolved'])->default('failed');
            $table->timestamps();

            $table->softDeletes();
            $table->index('document_id');
            $table->index('company_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zatca_failed_logs');
    }
};
