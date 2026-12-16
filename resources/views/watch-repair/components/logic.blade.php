<!-- Component Selection Modal -->
<div id="componentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Select Mobile Component</h3>
                    <button type="button" onclick="closeComponentModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                <!-- Component Type Selector -->
                <div class="mb-4">
                    <label for="component_type_select" class="block text-sm font-medium text-gray-700 mb-2">Component
                        Type</label>
                    <select id="component_type_select" onchange="changeComponentType()"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="battery">Battery Types</option>
                        <option value="movement">Display / Screen Types</option>
                        <option value="circuit">IC / Board Types</option>
                        <option value="coil">Flex / Coil Types</option>
                        <option value="strap">Back Glass / Frame Types</option>
                    </select>
                </div>

                <!-- Search Box -->
                <div class="mb-4">
                    <input type="text" id="component_search" onkeyup="filterComponents()"
                        placeholder="Search components..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Component List -->
                <div class="mb-4 max-h-64 overflow-y-auto border border-gray-200 rounded-lg">
                    <div id="component_list" class="p-2">
                        <!-- Components will be populated here by JavaScript -->
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeComponentModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Cancel</button>
                    <button type="button" onclick="insertSelectedComponent()"
                        class="px-4 py-2 bg-sky-500 hover:bg-sky-400 text-white rounded-lg">Insert</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Brand Selection Modal -->
<div id="brandModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Select Phone Brand</h3>
                    <button type="button" onclick="closeBrandModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                <!-- Search Box -->
                <div class="mb-4">
                    <input type="text" id="brand_search" onkeyup="filterBrands()" placeholder="Search brands..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Brand List -->
                <div class="mb-4 max-h-64 overflow-y-auto border border-gray-200 rounded-lg">
                    <div id="brand_list" class="p-2">
                        <!-- Brands will be populated here by JavaScript -->
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeBrandModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Cancel</button>
                    <button type="button" onclick="insertSelectedBrand()"
                        class="px-4 py-2 bg-sky-500 hover:bg-sky-400 text-white rounded-lg">Insert</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Component data from backend
    const componentData = {
        battery: @json($batteryTypes),
        movement: @json($movementTypes),
        circuit: @json($circuitTypes),
        coil: @json($coilTypes),
        strap: @json($strapTypes)
    };

    // Brand data from backend
    const brandData = @json($brands ?? []);

    let currentTargetTextarea = '';
    let selectedComponent = null;
    let selectedBrand = null;

    // Open component modal
    function openComponentModal(targetField) {
        currentTargetTextarea = targetField;
        document.getElementById('componentModal').classList.remove('hidden');
        changeComponentType(); // Load initial components
    }

    // Close component modal
    function closeComponentModal() {
        document.getElementById('componentModal').classList.add('hidden');
        selectedComponent = null;
        document.getElementById('component_search').value = '';
    }

    // Change component type
    function changeComponentType() {
        const selectedType = document.getElementById('component_type_select').value;
        displayComponents(componentData[selectedType]);
        selectedComponent = null;
    }

    // Display components in the list
    function displayComponents(components) {
        const listContainer = document.getElementById('component_list');
        listContainer.innerHTML = '';

        if (components.length === 0) {
            listContainer.innerHTML = '<p class="text-gray-500 text-center py-4">No components found</p>';
            return;
        }

        components.forEach(component => {
            const componentElement = document.createElement('div');
            componentElement.className = 'rounded border-b border-gray-100 component-item';
            componentElement.innerHTML = `
                <label for="rb-${component.id}" class="flex items-center justify-between p-2 cursor-pointer hover:bg-blue-50">
                    <span class="font-medium">${component.name}</span>
                    <input type="radio" id="rb-${component.id}" name="selected_component" value="${component.name}" 
                           onchange="selectComponent('${component.name}')" 
                           class="text-blue-600">
                </label>
            `;
            listContainer.appendChild(componentElement);
        });
    }

    // Filter components based on search
    function filterComponents() {
        const searchTerm = document.getElementById('component_search').value.toLowerCase();
        const selectedType = document.getElementById('component_type_select').value;
        const filteredComponents = componentData[selectedType].filter(component => 
            component.name.toLowerCase().includes(searchTerm)
        );
        displayComponents(filteredComponents);
    }

    // Select a component
    function selectComponent(componentName) {
        selectedComponent = componentName;
    }

    // Insert selected component into textarea
    function insertSelectedComponent() {
        if (!selectedComponent) {
            alert('Please select a component first');
            return;
        }

        const targetTextareaId = currentTargetTextarea === 'item' ? 'item_description' : 'repair_description';
        const textarea = document.getElementById(targetTextareaId);
        
        // Get current cursor position
        const cursorPos = textarea.selectionStart;
        const textBefore = textarea.value.substring(0, cursorPos);
        const textAfter = textarea.value.substring(cursorPos);
        
        // Insert component name at cursor position
        const insertText = selectedComponent;
        textarea.value = textBefore + insertText + textAfter + " ";
        
        // Set cursor position after inserted text
        const newCursorPos = cursorPos + insertText.length + 1;
        textarea.setSelectionRange(newCursorPos, newCursorPos);
        textarea.focus();

        closeComponentModal();
    }

    // =============== BRAND MODAL FUNCTIONS ===============

    // Open brand modal
    function openBrandModal() {
        document.getElementById('brandModal').classList.remove('hidden');
        displayBrands(brandData); // Load all brands initially
    }

    // Close brand modal
    function closeBrandModal() {
        document.getElementById('brandModal').classList.add('hidden');
        selectedBrand = null;
        document.getElementById('brand_search').value = '';
    }

    // Display brands in the list
    function displayBrands(brands) {
        const listContainer = document.getElementById('brand_list');
        listContainer.innerHTML = '';

        if (brands.length === 0) {
            listContainer.innerHTML = '<p class="text-gray-500 text-center py-4">No brands found</p>';
            return;
        }

        brands.forEach(brand => {
            const brandElement = document.createElement('div');
            brandElement.className = 'rounded border-b border-gray-100 brand-item';
            brandElement.innerHTML = `
                <label for="rb-brand-${brand.id}" class="flex items-center justify-between p-2 cursor-pointer hover:bg-blue-50">
                    <span class="font-medium">${brand.name}</span>
                    <input type="radio" id="rb-brand-${brand.id}" name="selected_brand" value="${brand.name}" 
                           onchange="selectBrand('${brand.name}')" 
                           class="text-blue-600">
                </label>
            `;
            listContainer.appendChild(brandElement);
        });
    }

    // Filter brands based on search
    function filterBrands() {
        const searchTerm = document.getElementById('brand_search').value.toLowerCase();
        const filteredBrands = brandData.filter(brand => 
            brand.name.toLowerCase().includes(searchTerm)
        );
        displayBrands(filteredBrands);
    }

    // Select a brand
    function selectBrand(brandName) {
        selectedBrand = brandName;
    }

    // Insert selected brand into item description textarea
    function insertSelectedBrand() {
        if (!selectedBrand) {
            alert('Please select a brand first');
            return;
        }

        const textarea = document.getElementById('item_description');
        
        // Get current cursor position
        const cursorPos = textarea.selectionStart;
        const textBefore = textarea.value.substring(0, cursorPos);
        const textAfter = textarea.value.substring(cursorPos);
        
        // Insert brand name at cursor position
        const insertText = selectedBrand;
        textarea.value = textBefore + insertText + textAfter + " ";
        
        // Set cursor position after inserted text
        const newCursorPos = cursorPos + insertText.length + 1;
        textarea.setSelectionRange(newCursorPos, newCursorPos);
        textarea.focus();

        closeBrandModal();
    }

    // Close modal when clicking outside
    document.getElementById('componentModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeComponentModal();
        }
    });

    document.getElementById('brandModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeBrandModal();
        }
    });
</script>