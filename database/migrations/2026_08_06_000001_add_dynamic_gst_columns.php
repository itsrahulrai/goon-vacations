<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->decimal('gst_percentage', 5, 2)->default(5.00)->after('discount');
        });

        Schema::table('cruises', function (Blueprint $table) {
            $table->decimal('gst_percentage', 5, 2)->default(5.00);
        });

        Schema::table('bookings', function (Blueprint $table) {
            // Rate actually applied at booking time — kept independent of the package's
            // current GST setting so historical invoices never change retroactively.
            $table->decimal('gst_percentage', 5, 2)->default(5.00)->after('tax_amount');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('gst_percentage');
        });

        Schema::table('cruises', function (Blueprint $table) {
            $table->dropColumn('gst_percentage');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('gst_percentage');
        });
    }
};
