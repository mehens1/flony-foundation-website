<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $columns = [
            'full_name' => Schema::hasColumn('contact_page_forms', 'full_name'),
            'email' => Schema::hasColumn('contact_page_forms', 'email'),
            'phone_number' => Schema::hasColumn('contact_page_forms', 'phone_number'),
            'message' => Schema::hasColumn('contact_page_forms', 'message'),
            'status' => Schema::hasColumn('contact_page_forms', 'status'),
            'admin_notes' => Schema::hasColumn('contact_page_forms', 'admin_notes'),
            'ip_address' => Schema::hasColumn('contact_page_forms', 'ip_address'),
            'user_agent' => Schema::hasColumn('contact_page_forms', 'user_agent'),
        ];

        Schema::table('contact_page_forms', function (Blueprint $table) use ($columns) {
            if (! $columns['full_name']) {
                $table->string('full_name')->nullable();
            }

            if (! $columns['email']) {
                $table->string('email')->nullable()->index();
            }

            if (! $columns['phone_number']) {
                $table->string('phone_number')->nullable();
            }

            if (! $columns['message']) {
                $table->text('message')->nullable();
            }

            if (! $columns['status']) {
                $table->string('status')->default('new')->index();
            }

            if (! $columns['admin_notes']) {
                $table->text('admin_notes')->nullable();
            }

            if (! $columns['ip_address']) {
                $table->string('ip_address', 45)->nullable();
            }

            if (! $columns['user_agent']) {
                $table->text('user_agent')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
