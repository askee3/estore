// database/migrations/{timestamp}_create_collections_table.php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollectionsTable extends Migration
{
    public function up()
    {
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable(); // Optional: If you want an image field
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('collections');
    }
}
