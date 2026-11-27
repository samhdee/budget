@php
    use App\Models\Label;
    use App\Models\Transaction;

    // Graph : dépenses par catégorie
    $expanses_charges = $expanses->filter(function ($item) {
        return $item->labels->isNotEmpty() && !empty($item->category) && $item->category->appellation === 'Charges';
    })->values();

    /** @var Transaction $related_expanses */
    foreach ($expanses_charges as $related_expanses) {
        /** @var Label $label */
        foreach ($related_expanses->labels as $label) {
            if (empty($values_exp_charges['values'][$label->appellation])) {
                $values_exp_charges['values'][$label->appellation] = abs($related_expanses->amount);
                $values_exp_charges['labels'][$label->appellation] = $label->appellation;
            } else {
                $values_exp_charges['values'][$label->appellation] += abs($related_expanses->amount);
            }
        }
    }

    if (!empty($values_exp_charges)) {
        ksort($values_exp_charges['values']);
        ksort($values_exp_charges['labels']);
        $values_exp_charges['values'] = array_values($values_exp_charges['values']);
        $values_exp_charges['labels'] = array_values($values_exp_charges['labels']);
    }

    // Graph : dépenses par label
    $expanses_loisirs = $expanses->filter(function ($item) {
        return $item->labels->isNotEmpty() && !empty($item->category) && $item->category->appellation === 'Loisirs';
    })->values();

    /** @var Transaction $related_expanses */
    foreach ($expanses_loisirs as $related_expanses) {
        /** @var Label $label */
        foreach ($related_expanses->labels as $label) {
            if (empty($values_exp_loisirs['values'][$label->appellation])) {
                $values_exp_loisirs['values'][$label->appellation] = abs($related_expanses->amount);
                $values_exp_loisirs['labels'][$label->appellation] = $label->appellation;
            } else {
                $values_exp_loisirs['values'][$label->appellation] += abs($related_expanses->amount);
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

<div class="row justify-content-between">
    @if (!empty($values_exp_charges))
        <div class="col-5">
            <h3 class="text-center">Charges - Dépenses par labels</h3>

            <canvas
                id="dashboard-exp-charges-chart"
                class="mt-3"
                data-values='@json($values_exp_charges)'
            ></canvas>
        </div>
    @endif

    @if (!empty($values_exp_loisirs))
        <div class="col-5">
            <h3 class="text-center">Loisirs - Dépenses par labels</h3>

            <canvas
                id="dashboard-exp-loisirs-chart"
                class="mt-3"
                data-values='@json($values_exp_loisirs)'
            ></canvas>
        </div>
    @endif
</div>
