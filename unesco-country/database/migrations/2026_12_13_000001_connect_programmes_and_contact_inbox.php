<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programmes', fn (Blueprint $table) => $table->string('sector')->default('education')->index());
        foreach (config('zimnatcom.sectors', []) as $slug => $sector) {
            DB::table('programmes')->whereIn('slug', array_keys($sector['programmes'] ?? []))->update(['sector' => $slug]);
        }
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('status')->default('new')->index();
            $table->text('internal_notes')->nullable();
            $table->string('notification_status')->default('not_configured')->index();
            $table->timestamp('notified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('programmes', fn (Blueprint $table) => $table->dropColumn('sector'));
        Schema::table('contact_messages', fn (Blueprint $table) => $table->dropColumn(['status', 'internal_notes', 'notification_status', 'notified_at']));
    }
};
