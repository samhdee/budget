<?php

namespace App\Http\Controllers;

use App\Exceptions\ProductNameNotFound;
use App\Models\GroceriesItem;
use App\Models\GroceryBrand;
use App\Models\GroceryCategory;
use App\Models\GroceryOrder;
use App\Models\GroceryProduct;
use App\Models\GroceryProvider;
use Exception;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Storage;
use Symfony\Component\DomCrawler\Crawler;

class ImportPicardStatement extends Controller
{
    private const string PROVIDER_NAME = 'Picard';
    private GroceryProvider $provider;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('imports.picard_statements.index');
    }

    /**
     * Store a newly created resource in storage.
     * @throws \Throwable
     */
    public function store(Request $request)
    {
        $request->validate([
            // @TODO: ajouter le mime
            'files' => 'required|max:2048',
        ]);

        // Création ou récupération du provider Picard
        $this->storeOrGetProvider();

        $request_file = $request->file('files');
        Storage::disk('picard')->putFileAs('/', $request_file, $request_file->getClientOriginalName());
        $all_files = Storage::disk('picard')->files('/');
        $message_bag = [];
        $lines = 0;

        foreach ($all_files as $file) {
            if (!preg_match('/\.html$/', $file)) {
                continue;
            }

            // Récupère le fichier à importer
            $file_content = file_get_contents(storage_path("picard/{$file}"));
            $file_content = str_replace(
                '<th class="pi-AccountOrderDetails-cell pi-AccountOrderDetails-cell--prod"',
                '<td class="pi-AccountOrderDetails-cell pi-AccountOrderDetails-cell--prod"',
                $file_content
            );
            $crawler = new Crawler($file_content);

            // Récupère la date de la commande
            $raw_ordered_at = $this->cleanNodeText(
                $crawler->filter(
                    'div.pi-AccountOrderDetails-infosItem.pi-AccountOrderDetails-infosItem--commande p.pi-AccountOrderDetails-info'
                )->first()
            );

            $ordered_at = parseDateMultiFormat(str_replace('Commande passée le : ', '', $raw_ordered_at))
                ->format('Y-m-d');

            // Récupère le numéro de la commande
            $raw_order_number = $crawler->filter('h1.pi-AccountOrderDetails-title')->first();

            $order_number = str_replace(
                'Détail de ma commande ',
                '',
                $this->cleanNodeText($raw_order_number)
            );

            DB::beginTransaction();
            $groc_category = null;

            try {
                $order = $this->storeOrder($ordered_at, $order_number);

                $crawler->filter('table.pi-AccountOrderDetails-table tbody tr')
                    ->each(function (Crawler $node_line) use (&$lines, $order, &$groc_category) {
                        $node_boxes = $node_line->filter('td');

                        if ($node_boxes->count() === 1) {
                            $groc_category = $this->storeOrGetCategory($this->cleanNodeText($node_boxes->first()));
                        } else {
                            $raw_product_name_filter = $node_boxes->filter('td.pi-AccountOrderDetails-cell--prod a.pi-AccountOrderDetails-link');

                            if ($raw_product_name_filter->count() === 0) {
                                throw new ProductNameNotFound("Catégorie {$groc_category->name} - Item n°{$i}");
                            }

                            $product_name = $this->cleanNodeText($raw_product_name_filter->first());
                            $groc_product = $this->storeOrGetProduct($product_name, $groc_category);

                            // Item
                            $raw_price = $node_boxes->filter(
                                'td.pi-AccountOrderDetails-cell--price span.pi-AccountOrderDetails-price--only'
                            )->first();
                            $price = str_replace([' ', '€', ','], ['', '', '.'], $this->cleanNodeText($raw_price));
                            $this->storeItem($groc_product, $price, $order);

                            $lines++;
                        }
                });

                DB::commit();
            } catch (UniqueConstraintViolationException $e) {
                $errors[] = 'Cet item existe déjà (' . $e->getMessage() . ').';
                DB::rollBack();
            } catch (ProductNameNotFound $e) {
                $errors[] = 'Un nom de produit n’a pas été trouvé : ' . $e->getMessage();
                DB::rollBack();
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
                DB::rollBack();
            }

            Storage::disk('picard')->move("/{$file}", "/parsed/{$file}");
        }

        if (!empty($errors)) {
            $message_bag['error'] = 'Des erreurs ont eu lieu : <pre>' . print_r($errors, true) . '</pre>';
        } elseif (!empty($lines)) {
            $message_bag['message'] = "{$lines} lignes importées avec succès !";
        }

        if (empty($message_bag)) {
            $message_bag['warning'] = 'Aucune ligne trouvée.';
        }

        return redirect(route('import_picard_index'))->with($message_bag);
    }

    private function cleanNodeText(Crawler $node)
    {
        return trim(preg_replace("/\xc2\xa0/", ' ', $node->text()));
    }

    private function storeOrder($ordered_at, $order_number)
    {
        return GroceryOrder::create([
            'ordered_at' => $ordered_at,
            'order_number' => $order_number,
        ]);
    }

    private function storeOrGetProvider()
    {
        $provider = GroceryProvider::query()
            ->select('id')
            ->where('name', self::PROVIDER_NAME)
            ->first();

        if (empty($provider)) {
            $provider = GroceryProvider::create(['name' => self::PROVIDER_NAME]);
        }

        $this->provider = $provider;
    }

    private function storeOrGetCategory($category_name)
    {
        $groc_category = GroceryCategory::query()
            ->select(['id'])
            ->where('name', $category_name)
            ->where('grocery_provider_id', $this->provider->id)
            ->first();

        if (empty($groc_category)) {
            $groc_category = GroceryCategory::create([
                'name' => $category_name,
                'pretty_name' => $category_name,
                'grocery_provider_id' => $this->provider->id,
            ]);
        }

        return $groc_category;
    }

    private function storeOrGetBrand($brand_name)
    {
        $groc_brand = GroceryBrand::query()
            ->select(['id', 'name'])
            ->where('name', $brand_name)
            ->where('grocery_provider_id', $this->provider->id)
            ->first();

        if (empty($groc_brand)) {
            $groc_brand = GroceryBrand::create([
                'name' => $brand_name,
                'grocery_provider_id' => $this->provider->id,
            ]);
        }

        return $groc_brand;
    }

    private function storeOrGetProduct($product_name, GroceryCategory $groc_category, ?GroceryBrand $groc_brand = null)
    {
        $query = GroceryProduct::query()
            ->select(['id'])
            ->where('name', $product_name);

        if (!empty($groc_brand)) {
            $query->where('grocery_brand_id', $groc_brand->id);
        }

        $groc_product = $query->where('grocery_provider_id', $this->provider->id)
            ->first();

        if (empty($groc_product)) {
            $groc_product = GroceryProduct::create([
                'name' => $product_name,
                'pretty_name' => $product_name,
                'grocery_category_id' => $groc_category->id,
                'grocery_provider_id' => $this->provider->id,
                'grocery_brand_id' => !empty($groc_brand) ? $groc_brand->id : null,
            ]);
        }

        return $groc_product;
    }

    private function storeItem(GroceryProduct $product, $price, GroceryOrder $order)
    {
        GroceriesItem::create([
            'grocery_product_id' => $product->id,
            'price' => $price,
            'grocery_order_id' => $order->id,
        ]);
    }
}
