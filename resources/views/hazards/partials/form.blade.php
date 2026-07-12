<div class="form-grid">
    <div class="form-row">
        <label for="user_name">Reporter Name</label>
        <input id="user_name" name="user_name" value="{{ old('user_name', $hazard->user_name) }}" maxlength="100">
    </div>

    <div class="form-row">
        <label>Hazard Category</label>
        <div class="radio-group">
            @foreach ($categories as $category)
                <label class="radio-option">
                    <input
                        type="radio"
                        name="category"
                        value="{{ $category->name }}"
                        @checked(old('category', $hazard->category) === $category->name)
                        required
                    >
                    <span>{{ $category->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="form-row">
        <label for="hazard_detail">Hazard Detail</label>
        @php
            $detailsByCategory = config('hazards.details');
            $selectedCategory = old('category', $hazard->category);
            $selectedDetail = old('hazard_detail', $hazard->hazard_detail);
        @endphp
        <select id="hazard_detail" name="hazard_detail">
            <option value="">Select detail</option>
            @foreach (($detailsByCategory[$selectedCategory] ?? []) as $detail)
                <option value="{{ $detail }}" @selected($selectedDetail === $detail)>{{ $detail }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-row full">
        <label for="description">Description</label>
        <textarea id="description" name="description" required>{{ old('description', $hazard->description) }}</textarea>
    </div>

    <div class="form-row">
        <label for="latitude">Latitude</label>
        <input id="latitude" name="latitude" type="number" step="0.000001" min="-90" max="90" value="{{ old('latitude', $hazard->latitude) }}" required>
    </div>

    <div class="form-row">
        <label for="longitude">Longitude</label>
        <input id="longitude" name="longitude" type="number" step="0.000001" min="-180" max="180" value="{{ old('longitude', $hazard->longitude) }}" required>
    </div>

    <div class="form-row">
        <label for="device_info">Device Info</label>
        <input id="device_info" name="device_info" value="{{ old('device_info', $hazard->device_info) }}" maxlength="255">
    </div>

    <div class="form-row">
        <label for="timestamp">Date and Time</label>
        <input id="timestamp" name="timestamp" type="datetime-local" value="{{ old('timestamp', optional($hazard->timestamp)->format('Y-m-d\TH:i')) }}">
    </div>
</div>

<script>
    (() => {
        const detailsByCategory = @json($detailsByCategory);
        const categoryInputs = Array.from(document.querySelectorAll('input[name="category"]'));
        const detailSelect = document.getElementById('hazard_detail');
        const selectedDetail = @json($selectedDetail);

        function selectedCategory() {
            return categoryInputs.find((input) => input.checked)?.value || '';
        }

        function syncDetails(preferredValue = selectedDetail) {
            const options = detailsByCategory[selectedCategory()] || [];

            detailSelect.innerHTML = '<option value="">Select detail</option>';

            options.forEach((detail) => {
                const option = document.createElement('option');
                option.value = detail;
                option.textContent = detail;
                option.selected = detail === preferredValue;
                detailSelect.appendChild(option);
            });
        }

        categoryInputs.forEach((input) => {
            input.addEventListener('change', () => syncDetails(''));
        });

        syncDetails();
    })();
</script>
