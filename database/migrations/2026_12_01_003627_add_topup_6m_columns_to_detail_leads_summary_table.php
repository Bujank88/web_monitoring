<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_leads_summary', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_leads_summary', 'topup_6m_total')) {
                $table->decimal('topup_6m_total', 15, 2)->default(0)->after('total_settlement_klien');
            }
            if (!Schema::hasColumn('detail_leads_summary', 'topup_6m_count')) {
                $table->unsignedInteger('topup_6m_count')->default(0)->after('topup_6m_total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detail_leads_summary', function (Blueprint $table) {
            if (Schema::hasColumn('detail_leads_summary', 'topup_6m_count')) {
                $table->dropColumn('topup_6m_count');
            }
            if (Schema::hasColumn('detail_leads_summary', 'topup_6m_total')) {
                $table->dropColumn('topup_6m_total');
            }
        });
    }
};
