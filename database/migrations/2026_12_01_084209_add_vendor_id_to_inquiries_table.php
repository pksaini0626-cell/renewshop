<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->foreignId('vendor_id')
                ->nullable()
                ->after('product_id')
                ->constrained('vendors')
                ->nullOnDelete();
        });

        // Backfill vendor_id on existing inquiries from their associated product.
        DB::table('inquiries')
            ->whereNull('vendor_id')
            ->whereNotNull('product_id')
            ->orderBy('id')
            ->chunkById(100, function ($inquiries): void {
                $productVendorMap = DB::table('products')
                    ->whereIn('id', $inquiries->pluck('product_id')->unique()->all())
                    ->pluck('vendor_id', 'id');

                foreach ($inquiries as $inquiry) {
                    $vendorId = $productVendorMap[$inquiry->product_id] ?? null;

                    if ($vendorId !== null) {
                        DB::table('inquiries')
                            ->where('id', $inquiry->id)
                            ->update(['vendor_id' => $vendorId]);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('vendor_id');
        });
    }
};
