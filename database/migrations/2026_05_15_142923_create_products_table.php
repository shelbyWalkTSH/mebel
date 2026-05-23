<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('name');

            $table->string('slug')->unique();

            $table->text('description')->nullable();

            $table->decimal('price', 10, 2);

            $table->decimal('old_price', 10, 2)->nullable();

            $table->enum('type', [
                'wardrobe',
                'closet'
            ]);

            $table->string('material')->nullable();

            $table->string('color')->nullable();

            $table->integer('width')->nullable();

            $table->integer('height')->nullable();

            $table->integer('depth')->nullable();

            $table->integer('doors_count')->nullable();

            $table->boolean('is_active')->default(true);

            $table->boolean('is_hit')->default(false);

            $table->boolean('is_new')->default(false);

            $table->boolean('is_sale')->default(false);

            $table->string('seo_title')->nullable();

            $table->text('seo_description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}