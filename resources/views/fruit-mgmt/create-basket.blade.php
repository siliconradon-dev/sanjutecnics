@include('layouts.header')
<div class="flex flex-col flex-grow max-lg:h-fit">
    <!--breadcrumbs-->
    <div class="px-12 pt-5 max-sm:px-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <p class="inline-flex items-center text-sm font-medium text-gray-700">
                        <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                        </svg>
                        Main Panel
                    </p>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-400 rtl:rotate-180" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <p class="text-sm font-medium text-gray-700 ms-1 md:ms-2">Create Fruit Basket</p>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!--main panel-->
    <div class="p-6">
        <div class="bg-white rounded-lg border-2 p-6">
            <!-- Top Section - Basket Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">Product Name</label>
                    <input type="text" id="productName" name="name" placeholder="Enter basket name..."
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">Price (LKR)</label>
                    <input type="number" id="price" placeholder="0.00" min="0" name="price"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">QTY</label>
                    <input type="number" id="qty" placeholder="0" min="0" name="qty"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                </div>
                <!--custom select-->
                <div class="custom-select space-y-2">
                    <label class="text-sm font-medium text-gray-700">Category</label>
                    <select id="category_insert" name="category"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 hidden">
                        <option value="tropical">Tropical</option>
                        <option value="citrus">Citrus</option>
                        <option value="berries">Berries</option>
                        <option value="stone-fruits">Stone Fruits</option>
                        <option value="melons">Melons</option>
                    </select>
                </div>
            </div>
            <div class="mb-8">
                <label class="text-sm font-medium text-gray-700 block mb-2">Description</label>
                <textarea id="description" rows="4" placeholder="Describe your fruit basket..." name="desc"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 resize-none"></textarea>
            </div>

            <!-- Fruit Selection Section -->
            <div class="bg-gray-100 rounded-xl p-6">
                <div class="grid sm:grid-cols-2 gap-4 items-center mb-6">
                    <!--<h3 class="text-lg font-semibold text-gray-800">Select Fruits for Basket</h3>-->
                    <div class="relative flex-1">
                        <input type="text" id="searchFruits" placeholder="Search fruits..."
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-1 p-2.5 pl-10 w-full">
                        <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div>
                        <!--custom select-->
                        <div class="custom-select">
                            <select id="category_search"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-1 p-2.5 hidden">
                                <option value="0">Filter by Category</option>
                                <option value="tropical">Tropical</option>
                                <option value="citrus">Citrus</option>
                                <option value="berries">Berries</option>
                                <option value="stone-fruits">Stone Fruits</option>
                                <option value="melons">Melons</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Fruit Grid -->
                <div id="fruitGrid" class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                    <!-- Fruits will be populated by JavaScript -->
                </div>

                <!-- Selected Fruits Summary -->
                <div class="bg-white rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-800 mb-3">Selected Fruits (<span id="selectedCount">0</span>)
                    </h4>
                    <div id="selectedFruits" class="space-y-2">
                        <p class="text-gray-500 text-sm" id="noSelection">No fruits selected yet</p>
                    </div>
                    <div class="mt-3 pt-3 border-t">
                        <div class="flex justify-between sm:items-center max-sm:flex-col gap-3">
                            <span class="font-medium">Total Fruit Cost:</span>
                            <span class="text-lg font-bold" style="color: var(--primary-color)">LKR <span
                                    id="totalCost">0.00</span></span>
                        </div>
                    </div>
                </div>

                <!-- Add Button -->
                <button id="addBasket" type="submit"
                    class="w-full py-4 text-white font-semibold rounded-lg disabled:opacity-50 disabled:cursor-not-allowed bg-[{{ $settings[7]->value}}]">
                    Add Fruit Basket
                </button>
            </div>
    </div>
</div>

<div class="flex-grow"></div>
@include('layouts.footer')
</div>

</body>

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
<script src="../../../scripts/common.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.19/jspdf.plugin.autotable.min.js"></script>

<script>
    // Sample fruit data
    // const fruits = [
    //     { id: 1, name: 'Apple', price: 150, image: '🍎', category: 'tropical' },
    //     { id: 2, name: 'Banana', price: 80, image: '🍌', category: 'tropical' },
    //     { id: 3, name: 'Orange', price: 120, image: '🍊', category: 'citrus' },
    //     { id: 4, name: 'Grapes', price: 300, image: '🍇', category: 'berries' },
    //     { id: 5, name: 'Pineapple', price: 200, image: '🍍', category: 'tropical' },
    //     { id: 6, name: 'Mango', price: 250, image: '🥭', category: 'tropical' },
    //     { id: 7, name: 'Strawberry', price: 400, image: '🍓', category: 'berries' },
    //     { id: 8, name: 'Watermelon', price: 180, image: '🍉', category: 'melons' },
    //     { id: 9, name: 'Kiwi', price: 350, image: '🥝', category: 'citrus' },
    //     { id: 10, name: 'Pears', price: 150, image: '🍐', category: 'tropical' }
    // ];

    // Get fruits from backend
    const fruits = @json($fruits).map(fruit => ({
        id: fruit.id,
        name: fruit.name,
        price: fruit.price,
        image: fruit.image ? `<img src="/${fruit.image}" class="w-10 h-10 inline object-cover rounded-full border border-gray-300" alt="${fruit.name}">` : '🍏',
        category: fruit.category || 'tropical' // fallback if no category
    }));

    let selectedFruits = [];
    let filteredFruits = [...fruits];

    // DOM Elements
    const fruitGrid = document.getElementById('fruitGrid');
    const searchInput = document.getElementById('searchFruits');
    const selectedCount = document.getElementById('selectedCount');
    const selectedFruitsDiv = document.getElementById('selectedFruits');
    const noSelection = document.getElementById('noSelection');
    const totalCost = document.getElementById('totalCost');
    const addButton = document.getElementById('addBasket');
    const categorySelect = document.getElementById('category_search');

    // Initialize
    function init() {
        renderFruits();
        setupEventListeners();
    }

    // Render fruit grid
    function renderFruits() {
        fruitGrid.innerHTML = '';
        filteredFruits.forEach(fruit => {
            const isSelected = selectedFruits.some(sf => sf.id === fruit.id);
            const fruitCard = document.createElement('div');
            fruitCard.className = `
            relative bg-white rounded-xl p-4 border-2 cursor-pointer transition-all duration-200 hover:shadow-md
            ${isSelected ? 'border-primary shadow-lg transform scale-105' : 'border-gray-200 hover:border-gray-300'}
        `;

            fruitCard.innerHTML = `
            <div class="text-center">
                <div class="text-4xl mb-2">${fruit.image}</div>
                <h5 class="font-medium text-gray-800 mb-1">${fruit.name}</h5>
                <p class="text-sm text-gray-600">LKR ${fruit.price}</p>
                ${isSelected ? '<div class="absolute top-2 right-2 w-6 h-6 bg-primary rounded-full flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg></div>' : ''}
            </div>
        `;

            fruitCard.addEventListener('click', () => toggleFruit(fruit));
            fruitGrid.appendChild(fruitCard);
        });
    }

    // Toggle fruit selection
    function toggleFruit(fruit) {
        const existingIndex = selectedFruits.findIndex(sf => sf.id === fruit.id);

        if (existingIndex !== -1) {
            selectedFruits.splice(existingIndex, 1);
        } else {
            selectedFruits.push({ ...fruit, quantity: .5 });
        }

        updateSelectedFruits();
        renderFruits();
    }

    // Update selected fruits display
    function updateSelectedFruits() {
        selectedCount.textContent = selectedFruits.length;

        if (selectedFruits.length === 0) {
            noSelection.style.display = 'block';
            selectedFruitsDiv.innerHTML = '<p class="text-gray-500 text-sm" id="noSelection">No fruits selected yet</p>';
        } else {
            selectedFruitsDiv.innerHTML = '';
            selectedFruits.forEach(fruit => {
                const fruitItem = document.createElement('div');
                fruitItem.className = 'flex sm:items-center justify-between bg-gray-50 rounded-lg p-3 max-sm:flex-col gap-3';
                fruitItem.innerHTML = `
            <div class="flex items-center gap-3">
                <span class="text-2xl">${fruit.image}</span>
                <div>
                    <p class="font-medium text-gray-800">${fruit.name}</p>
                    <p class="text-sm text-gray-600">LKR ${fruit.price} each</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="updateQuantity(${fruit.id}, -1)" class="w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 flex items-center justify-center transition-colors">-</button>
                <span class="w-8 text-center font-medium">${fruit.quantity.toFixed(1)}</span>
                <button onclick="updateQuantity(${fruit.id}, 1)" class="w-8 h-8 rounded-full hover:bg-gray-300 flex items-center justify-center transition-colors" style="background-color: {{ $settings[7]->value}}; color: white;">+</button>
                <button onclick="removeSelectedFruit(${fruit.id})" class="ml-2 w-8 h-8 rounded-full bg-red-500 hover:bg-red-600 flex items-center justify-center transition-colors text-white" title="Remove">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;
                selectedFruitsDiv.appendChild(fruitItem);
            });
        }

        // Update total cost
        const total = selectedFruits.reduce((sum, fruit) => sum + (fruit.price * fruit.quantity), 0);
        totalCost.textContent = total.toFixed(2);
    }

    function removeSelectedFruit(fruitId) {
        selectedFruits = selectedFruits.filter(fruit => fruit.id !== fruitId);
        updateSelectedFruits();
        renderFruits();
    }

    // Update fruit quantity
    function updateQuantity(fruitId, change) {
        const fruit = selectedFruits.find(sf => sf.id === fruitId);
        if (fruit) {
            fruit.quantity = Math.max(0.5, Math.round((fruit.quantity + change * 0.5) * 2) / 2);
            updateSelectedFruits();
        }
    }

    // Listen for changes to the select value (custom select triggers this)
    categorySelect.addEventListener('change', filterFruits);

    // Also listen for custom select option selection (from common.js)
    document.querySelectorAll('.custom-select').forEach(customSelect => {
        customSelect.addEventListener('click', () => {
            // Use a short delay to ensure value is updated
            setTimeout(filterFruits, 50);
        });
    });

    // Filtering logic
    function filterFruits() {
        const query = searchInput.value.toLowerCase();
        const selectedCategory = categorySelect.value;

        filteredFruits = fruits.filter(fruit => {
            const matchesName = fruit.name.toLowerCase().includes(query);
            const matchesCategory = selectedCategory === '0' || fruit.category === selectedCategory;
            return matchesName && matchesCategory;
        });
        renderFruits();
    }

    // Setup event listeners
    function setupEventListeners() {
        searchInput.addEventListener('input', filterFruits);
        categorySelect.addEventListener('change', filterFruits);

        addButton.addEventListener('click', () => {
            const productName = document.getElementById('productName').value;
            const price = document.getElementById('price').value;
            const qty = document.getElementById('qty').value || 1;
            const category = document.getElementById('category_insert').value;
            const desc = document.getElementById('description').value;

            if (!productName || !price || selectedFruits.length === 0) {
                alert('Please fill in all fields and select at least one fruit!');
                return;
            }

            const basket = {
                name: productName,
                price: parseFloat(price),
                qty: parseInt(qty),
                category,
                desc,
                fruits: selectedFruits.map(fruit => ({
                    id: fruit.id,
                    quantity: fruit.quantity
                })),
                total_fruit_cost: selectedFruits.reduce((sum, fruit) => sum + (fruit.price * fruit.quantity), 0)
            };

            fetch("{{ route('store_basket') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify(basket)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    // Reset form
                    document.getElementById('productName').value = '';
                    document.getElementById('price').value = '';
                    document.getElementById('qty').value = '';
                    document.getElementById('description').value = '';
                    selectedFruits = [];
                    updateSelectedFruits();
                    renderFruits();
                } else {
                    alert(data.message || "Error creating basket");
                }
            })
            // .then(response => {
            //     if (response.ok) {
            //         alert(`Fruit basket "${productName}" added successfully! 🎉`);
            //         // Reset form
            //         document.getElementById('productName').value = '';
            //         document.getElementById('price').value = '';
            //         document.getElementById('qty').value = '';
            //         document.getElementById('description').value = '';
            //         selectedFruits = [];
            //         updateSelectedFruits();
            //         renderFruits();
            //     } else {
            //         response.json().then(data => alert(data.message || "Error creating basket"));
            //     }
            // })
            .catch(() => alert("Error creating basket"));
        });
    }

    // Make updateQuantity globally accessible
    window.updateQuantity = updateQuantity;

    // Initialize the app
    init();
</script>

</html>