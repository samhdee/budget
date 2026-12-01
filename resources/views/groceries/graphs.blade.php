@php
    use App\Models\GroceryProduct;
    use App\Models\GroceryProvider;
    use App\Models\Label;
    use App\Models\TransacRecurringPattern;
    use App\Models\Transaction;

    $groc_by_provider = [];

    // Graph : dépenses par fournisseur
    /** @var GroceryProvider $provider */
    foreach ($providers as $provider) {
        /** @var GroceryProduct[] $groceries */
        $provider_groceries = $groceries->filter(function ($grocery) use ($provider) {
            return $grocery->provider->id === $provider->id;
        })->values();
        $provider_groc_by_categ = $provider_groceries->groupBy(function ($item) {
            return $item->category->pretty_name;
        });

        if ($provider_groc_by_categ->isNotEmpty()) {
            foreach ($provider_groc_by_categ as $name_categ =>  $groc_categ) {
                $groc_by_provider[$provider->id]['labels'][$name_categ] = $name_categ;

                foreach ($groc_categ as $product_categ) {
                    if (empty($groc_by_provider[$provider->id]['values'][$name_categ])) {
                        $groc_by_provider[$provider->id]['values'][$name_categ] = 0;
                    }

                    $groc_by_provider[$provider->id]['values'][$name_categ] += $product_categ->items_sum_price;
                }
            }

            $groc_by_provider[$provider->id]['labels'] = array_values($groc_by_provider[$provider->id]['labels']);
            $groc_by_provider[$provider->id]['values'] = array_values($groc_by_provider[$provider->id]['values']);
        }
    }
@endphp

<div id="groceries-provider-wrapper" class="row justify-content-between">
    @if (!empty($groc_by_provider))
        @foreach($groc_by_provider as $groc_prov)
            <div class="col-5">
                <canvas
                    id="groceries-provider-{{ $provider->name }}-chart"
                    class="groceries-provider-chart"
                    data-values='@json($groc_prov)'
                    data-unit="€"
                    data-title="Dépenses vs. Revenus"
                ></canvas>
            </div>
        @endforeach
    @else
        <div class="text-center text-muted fst-italic">Rien (pour le moment)</div>
    @endif
</div>
