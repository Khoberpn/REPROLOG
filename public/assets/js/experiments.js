/**
 * Experiments Management Scripts
 * Dynamic row editors for parameters, numerical observations, and computational configurations.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Dynamic Parameters Builder
    const paramsContainer = document.getElementById('parameters-rows-container');
    const addParamBtn = document.getElementById('btn-add-param');

    if (paramsContainer && addParamBtn) {
        addParamBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'dynamic-row';
            row.innerHTML = `
                <input type="text" name="param_names[]" class="form-control" placeholder="Param Name (e.g. learning_rate)" required>
                <input type="text" name="param_values[]" class="form-control mono-input" placeholder="Value (e.g. 0.001)" required>
                <select name="param_types[]" class="form-control">
                    <option value="float">float</option>
                    <option value="int">int</option>
                    <option value="string">string</option>
                    <option value="boolean">boolean</option>
                    <option value="json">json</option>
                </select>
                <input type="text" name="param_units[]" class="form-control" placeholder="Unit (e.g. s, ms, eV)">
                <input type="text" name="param_descriptions[]" class="form-control" placeholder="Brief rationale or bounds">
                <button type="button" class="btn-remove-row" title="Remove parameter">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            `;
            paramsContainer.appendChild(row);
        });
    }

    // 2. Dynamic Numerical Metrics Builder
    const metricsContainer = document.getElementById('metrics-rows-container');
    const addMetricBtn = document.getElementById('btn-add-metric');

    if (metricsContainer && addMetricBtn) {
        addMetricBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'dynamic-row metric-row';
            row.innerHTML = `
                <input type="text" name="metric_names[]" class="form-control" placeholder="Metric (e.g. F1-Score)" required>
                <input type="text" name="metric_values[]" class="form-control mono-input" placeholder="Observed Value (e.g. 0.942)" required>
                <input type="text" name="metric_baselines[]" class="form-control mono-input" placeholder="Baseline (e.g. 0.880)">
                <input type="text" name="metric_units[]" class="form-control" placeholder="Unit (e.g. %, s)">
                <input type="text" name="metric_notes[]" class="form-control" placeholder="Confidence / variance notes">
                <button type="button" class="btn-remove-row" title="Remove metric">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            `;
            metricsContainer.appendChild(row);
        });
    }

    // 3. Dynamic Computational Config Builder
    const configContainer = document.getElementById('config-rows-container');
    const addConfigBtn = document.getElementById('btn-add-config');

    if (configContainer && addConfigBtn) {
        addConfigBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'dynamic-row config-row';
            row.innerHTML = `
                <input type="text" name="config_keys[]" class="form-control" placeholder="Key (e.g. cuda_version)" required>
                <input type="text" name="config_vals[]" class="form-control mono-input" placeholder="Value (e.g. 12.2)" required>
                <button type="button" class="btn-remove-row" title="Remove entry">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            `;
            configContainer.appendChild(row);
        });
    }

    // Delegate row removal
    document.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.btn-remove-row');
        if (removeBtn) {
            const row = removeBtn.closest('.dynamic-row');
            if (row) {
                row.remove();
            }
        }
    });
});
