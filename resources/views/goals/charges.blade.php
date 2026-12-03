@php
    use App\Models\Category;
    use App\Models\Label;
    use App\Models\Transaction;
    use Carbon\Carbon;
@endphp

<div class="row justify-content-between">
    <div class="col-5">
        <h2 class="text-center">Catégories</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Catégorie</th>
                    <th style="width: 6rem;">But</th>
                    <th style="width: 6rem;">Réel</th>
                    <th style="width: 3rem;">%</th>
                </tr>
            </thead>

            <tbody>
                @php /** @var Category $category */ @endphp
                @foreach ($categories as $category)
                    @if (!str_starts_with($category->appellation, 'Charges') || empty($category->goal))
                        @continue
                    @endif

                    @php
                        $total = abs($category->monthExpanses($current_month)->sum('amount'));
                        $percentage = 100 * $total / $category->goal;
                        $color_class = 'text-';

                        if ($percentage > 99) {
                            $color_class .= 'danger';
                        } elseif ($percentage > 90) {
                            $color_class .= 'warning';
                        } elseif ($percentage > 80) {
                            $color_class .= 'light-warning';
                        } else {
                            $color_class .= 'success';
                        }
                    @endphp

                    <tr>
                        <td class="{{ $color_class }}">{{ $category->appellation }}</td>

                        <td class="{{ $color_class }}">
                            {{ formatAmount($category->goal, 0) }}€
                        </td>

                        <td class="{{ $color_class }}">
                            {{ formatAmount($total) }}€
                        </td>

                        <td class="{{ $color_class }}">
                            {{ formatAmount($percentage, 0) }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @php
        $expanses_charges = $expanses->filter(function ($item) {
            return $item->labels->isNotEmpty()
                && !empty($item->category)
                && str_starts_with($item->category->appellation, 'Charges');
        })->values();
        $labels_charges = [];

        /** @var Transaction $related_expanses */
        foreach ($expanses_charges as $related_expanses) {
            /** @var Label $label_charge */
            foreach ($related_expanses->labels as $label_charge) {
                if (empty($label_charge->goal)) {
                    continue;
                }

                if (empty($labels_charges[$label_charge->id])) {
                    $labels_charges[$label_charge->id] = [
                        'appellation' => $label_charge->appellation,
                        'amount' => abs($related_expanses->amount),
                        'goal' => $label_charge->goal,
                    ];
                } else {
                    $labels_charges[$label_charge->id]['amount'] += abs($related_expanses->amount);
                }
            }
        }
    @endphp

    <div class="col-5">
        <h2 class="text-center">Labels</h2>

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Label</th>
                <th style="width: 6rem;">But</th>
                <th style="width: 6rem;">Réel</th>
                <th style="width: 3rem;">%</th>
            </tr>
            </thead>

            <tbody>
            @foreach ($labels_charges as $label_charge)
                @php
                    $percentage = 100 * $label_charge['amount'] / $label_charge['goal'];
                    $color_class = 'text-';

                    if ($percentage > 99) {
                        $color_class .= 'danger';
                    } elseif ($percentage > 90) {
                        $color_class .= 'warning';
                    } elseif ($percentage > 80) {
                        $color_class .= 'light-warning';
                    } else {
                        $color_class .= 'success';
                    }
                @endphp

                <tr>
                    <td class="{{ $color_class }}">{{ $label_charge['appellation'] }}</td>

                    <td class="{{ $color_class }}">
                        {{ formatAmount($label_charge['goal'], 0) }}€
                    </td>

                    <td class="{{ $color_class }}">
                        {{ formatAmount($label_charge['amount']) }}€
                    </td>

                    <td class="{{ $color_class }}">
                        {{ formatAmount($percentage, 0) }}%
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<hr class="my-5"/>

@php
    /** @var Transaction $related_expanses */
    foreach ($expanses_charges as $related_expanses) {
        /** @var Label $label_charge */
        foreach ($related_expanses->labels as $label_charge) {
            if (empty($values_exp_charges['values'][$label_charge->appellation])) {
                $values_exp_charges['values'][$label_charge->appellation] = abs($related_expanses->amount);
                $values_exp_charges['labels'][$label_charge->appellation] = $label_charge->appellation;
            } else {
                $values_exp_charges['values'][$label_charge->appellation] += abs($related_expanses->amount);
            }
        }
    }

    if (!empty($values_exp_charges)) {
        ksort($values_exp_charges['values']);
        ksort($values_exp_charges['labels']);
        $values_exp_charges['values'] = array_values($values_exp_charges['values']);
        $values_exp_charges['labels'] = array_values($values_exp_charges['labels']);
    }
@endphp

<div class="row justify-content-between">
    @if (!empty($values_exp_charges))
        <div class="col-5">
            <h3 class="text-center">Charges - Dépenses par labels</h3>

            <canvas
                id="dashboard-exp-charges-chart"
                class="mt-3"
                data-values='@json($values_exp_charges)'
                data-unit="€"
            ></canvas>
        </div>
    @endif
</div>
