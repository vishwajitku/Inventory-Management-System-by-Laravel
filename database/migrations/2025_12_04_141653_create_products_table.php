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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('code')->nullable();
            $table->string('image')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('warehouse_id')->nullable();       
            $table->unsignedBigInteger('supplier_id')->nullable();        
            $table->decimal('price' , 10,2)->nullable();
            $table->integer('stock_alert')->default(0);
            $table->text('note')->nullable();
            $table->integer('product_qty')->default(0);
            $table->decimal('discount' , 10,2)->default(0.00);
            $table->string('status')->default('Pending');
            $table->string('active')->default('1');
            $table->timestamps();

            // Foreign key constranints
             
            $table->foreign('category_id')->references('id')->on
            ('product_categories')->onDelete('cascade');   //If a category is deleted → delete all products linked to that category.
            $table->foreign('brand_id')->references('id')->on
            ('brands')->onDelete('set null');         //If the brand is deleted → set brand_id = NULL in the products table.
            $table->foreign('warehouse_id')->references('id')->on
            ('ware_houses')->onDelete('cascade');
            $table->foreign('supplier_id')->references('id')->on
            ('suppliers')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
