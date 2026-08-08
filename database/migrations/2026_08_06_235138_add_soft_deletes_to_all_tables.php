<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Liste des tables qui nécessitent softDeletes
        $tables = [
            'categories',
            'products',
            'clients',
            'suppliers',
            'orders',
            'order_items',
            'stock_movements',
            'reviews',
            'wishlists',
            'coupons',
            'invoices', // Si vous avez cette table
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->softDeletes();
                });
                echo "Ajout de deleted_at à la table {$tableName}\n";
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'categories',
            'products',
            'clients',
            'suppliers',
            'orders',
            'order_items',
            'stock_movements',
            'reviews',
            'wishlists',
            'coupons',
            'invoices',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropSoftDeletes();
                });
                echo "Suppression de deleted_at de la table {$tableName}\n";
            }
        }
    }
};
