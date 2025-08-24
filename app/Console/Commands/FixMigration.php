<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Color;
use App\Models\PosCartProduct;
use App\Models\Size;
use App\Repositories\CityRepository;
use App\Repositories\DriverOrderRepository;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FixMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-migration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Schema::create('test_table', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('test_name');
        //     $table->string('test_value');
        //     $table->timestamps();
        // });

        // Schema::dropIfExists('test_table');

        if (
            Schema::hasTable('countries') &&
            Schema::hasTable('cities') &&
            Schema::hasColumns('addresses', ['city_id']) &&
            Schema::hasColumns('delivery_charges', ['city_id']) &&
            DB::table('cities')->count() > 0
        ) {
            $this->info('Fixing addresses table data...');
            $addresses = DB::table('addresses')->get();
            $bar = $this->output->createProgressBar(count($addresses));

            foreach ($addresses as $address) {
                $city_id = $address->city_id ?? CityRepository::query()->first()->id;

                DB::table('addresses')->where('id', $address->id)->update([
                    'city_id' => $city_id,
                    'address_type' => strtolower($address->address_type),
                ]);

                $bar->advance();
            }

            $bar->finish();
            $this->output->success('addresses table has been fixed');

            $this->info('Removing delivery charges without city_id...');
            DB::table('delivery_charges')->whereNull('city_id')->delete();
            $this->output->success('delivery charges without city_id has been removed');
        }

        $this->info('Adding color_id and size_id columns to pos_cart_products table...');

        if (Schema::hasColumns('pos_cart_products', ['color_id', 'size_id'])) {
            $this->line('pos_cart_products table already has color_id and size_id columns. skipping...');
        } else {
            Schema::table('pos_cart_products', function (Blueprint $table) {
                $table->foreignIdFor(Color::class)->nullable()->after('product_id')->constrained()->nullOnDelete();
                $table->foreignIdFor(Size::class)->nullable()->after('color_id')->constrained()->nullOnDelete();
            });

            $this->output->success('color_id and size_id columns have been added to pos_cart_products table');
            $this->info('Updating color_id and size_id column values...');
            $posCartProducts = PosCartProduct::all();
            $bar = $this->output->createProgressBar(count($posCartProducts));

            foreach ($posCartProducts as $posCartProduct) {
                $colorId = null;
                $sizeId = null;

                if ($posCartProduct->color) {
                    $colorObj = $posCartProduct->product->colors()->where('name', $posCartProduct->color)->first();

                    if ($colorObj) {
                        $colorId = $colorObj->id;
                    }
                }

                if ($posCartProduct->size) {
                    $sizeObj = $posCartProduct->product->sizes()->where('name', $posCartProduct->size)->first();

                    if ($sizeObj) {
                        $sizeId = $sizeObj->id;
                    }
                }

                DB::table('pos_cart_products')->where('id', $posCartProduct->id)->update([
                    'color_id' => $colorId,
                    'size_id' => $sizeId,
                ]);

                $bar->advance();
            }

            $bar->finish();
            $this->output->success('color_id and size_id column values have been updated');
            $this->info('Removing color and size columns from pos_cart_products table...');

            Schema::table('pos_cart_products', function (Blueprint $table) {
                $table->dropColumn(['color', 'size']);
            });

            $this->output->success('color and size columns have been removed from pos_cart_products table');
        }

        $this->info('Renaming generate_settings table to general_settings table...');

        if (Schema::hasTable('general_settings')) {
            $this->line('generate_settings table has already been renamed. skipping...');
        } elseif (Schema::hasTable('generate_settings')) {
            Schema::rename('generate_settings', 'general_settings');
            $this->output->success('generate_settings table has been renamed to general_settings table');
            $this->info('Updating migration records...');
            $migration = DB::table('migrations')->where('migration', '2024_01_27_072753_create_generate_settings_table')->first();

            if ($migration) {
                DB::table('migrations')->where('migration', '2024_01_27_072753_create_generate_settings_table')->update([
                    'migration' => '2024_01_27_072753_create_general_settings_table'
                ]);
            }

            $migration = DB::table('migrations')->where('migration', '2025_01_29_184648_add_columns_to_generate_settings_table')->first();

            if ($migration) {
                DB::table('migrations')->where('migration', '2025_01_29_184648_add_columns_to_generate_settings_table')->update([
                    'migration' => '2025_01_29_184648_add_columns_to_general_settings_table'
                ]);
            }

            $this->output->success('Migration records have been updated');
        } else {
            $this->line('generate_settings table does not exist. skipping...');
        }

        $this->info('Fixing wrong migration record for contact_us table...');
        $migration = DB::table('migrations')->where('migration', '2024_03_25_114533_create_contact_uses_table')->first();

        if ($migration) {
            DB::table('migrations')->where('migration', '2024_03_25_114533_create_contact_uses_table')->update([
                'migration' => '2024_03_25_114533_create_contact_us_table'
            ]);

            $this->output->success('Migration record for contact_us table has been fixed');
        } else {
            $this->line('Migration record for contact_us table has already been fixed. skipping...');
        }

        $this->info('Updating driver orders...');
        $driverOrders = DriverOrderRepository::getAll();
        $bar = $this->output->createProgressBar(count($driverOrders));

        foreach ($driverOrders as $driverOrder) {
            $order = $driverOrder->order;

            if ($order->order_status->value === OrderStatus::DELIVERED->value) {
                $driverOrder->update([
                    'is_completed' => true,
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->output->newLine();
        $this->output->success('Driver orders have been updated');

        $this->info('Everything is Done!');
    }
}
