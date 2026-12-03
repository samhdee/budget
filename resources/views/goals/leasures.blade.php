@php
    use App\Models\Category;
    use App\Models\Label;
    use App\Models\Transaction;use Carbon\Carbon;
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
                @if (!str_starts_with($category->appellation, 'Loisirs') || empty($category->goal))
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
        $expanses_loisirs = $expanses->filter(function ($item) {
            return $item->labels->isNotEmpty()
                && !empty($item->category)
                && str_starts_with($item->category->appellation, 'Loisirs');
        })->values();
        $labels_loisirs = [];

        /** @var Transaction $related_expanses */
        foreach ($expanses_loisirs as $related_expanses) {
            /** @var Label $label_loisir */
            foreach ($related_expanses->labels as $label_loisir) {
                if (empty($label_loisir->goal)) {
                    continue;
                }

                if (empty($labels_loisirs[$label_loisir->id])) {
                    $labels_loisirs[$label_loisir->id] = [
                        'appellation' => $label_loisir->appellation,
                        'amount' => abs($related_expanses->amount),
                        'goal' => $label_loisir->goal,
                    ];
                } else {
                    $labels_loisirs[$label_loisir->id]['amount'] += abs($related_expanses->amount);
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
            @foreach ($labels_loisirs as $label_loisir)
                @php
                    $percentage = 100 * $label_loisir['amount'] / $label_loisir['goal'];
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
                    <td class="{{ $color_class }}">{{ $label_loisir['appellation'] }}</td>

                    <td class="{{ $color_class }}">
                        {{ formatAmount($label_loisir['goal'], 0) }}€
                    </td>

                    <td class="{{ $color_class }}">
                        {{ formatAmount($label_loisir['amount']) }}€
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
    foreach ($expanses_loisirs as $related_expanses) {
        /** @var Label $label_loisir */
        foreach ($related_expanses->labels as $label_loisir) {
            if (empty($values_exp_loisirs['values'][$label_loisir->appellation])) {
                $values_exp_loisirs['values'][$label_loisir->appellation] = abs($related_expanses->amount);
                $values_exp_loisirs['labels'][$label_loisir->appellation] = $label_loisir->appellation;
            } else {
                $values_exp_loisirs['values'][$label_loisir->appellation] += abs($related_expanses->amount);
            }
        }
    }

    if (!empty($values_exp_loisirs)) {
        ksort($values_exp_loisirs['values']);
        ksort($values_exp_loisirs['labels']);
        $values_exp_loisirs['values'] = array_values($values_exp_loisirs['values']);
        $values_exp_loisirs['labels'] = array_values($values_exp_loisirs['labels']);
    }
@endphp

@if (!empty($values_exp_loisirs))
    <div class="col-5">
        <h3 class="text-center">Loisirs - Dépenses par labels</h3>

        <canvas
            id="dashboard-exp-loisirs-chart"
            class="mt-3"
            data-values='@json($values_exp_loisirs)'
            data-unit="€"
        ></canvas>
    </div>
@endif
