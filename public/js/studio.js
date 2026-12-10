
document.addEventListener('DOMContentLoaded', function () {
    const designs = window.caseKitaDesigns || {};
    const brandDesigns = window.caseKitaBrandDesigns || {};

    const models = {
        Apple: [
            'iPhone 11', 'iPhone 11 Pro', 'iPhone 11 Pro Max',
            'iPhone 12', 'iPhone 12 Pro', 'iPhone 12 Pro Max',
            'iPhone 13', 'iPhone 13 Pro', 'iPhone 13 Pro Max',
            'iPhone 14', 'iPhone 14 Plus', 'iPhone 14 Pro', 'iPhone 14 Pro Max',
            'iPhone 15', 'iPhone 15 Plus', 'iPhone 15 Pro', 'iPhone 15 Pro Max',
            'iPhone 16', 'iPhone 16 Plus', 'iPhone 16 Pro', 'iPhone 16 Pro Max'
        ],
        Samsung: [
            'Samsung Galaxy S20', 'Samsung Galaxy S21', 'Samsung Galaxy S22',
            'Samsung Galaxy S23', 'Samsung Galaxy S24', 'Samsung Galaxy S25',
            'Samsung Galaxy A15', 'Samsung Galaxy A25', 'Samsung Galaxy A35',
            'Samsung Galaxy A55'
        ],
        Xiaomi: [
            'Redmi 12', 'Redmi 13', 'Redmi 14C',
            'Redmi Note 10', 'Redmi Note 11', 'Redmi Note 12',
            'Redmi Note 13', 'Redmi Note 14',
            'Xiaomi 12', 'Xiaomi 13', 'Xiaomi 14', 'Xiaomi 15',
            'POCO X5', 'POCO X6', 'POCO X7'
        ],
        OPPO: [
            'OPPO A17', 'OPPO A18', 'OPPO A38', 'OPPO A58',
            'OPPO A78', 'OPPO A98', 'OPPO Reno 8', 'OPPO Reno 9',
            'OPPO Reno 10', 'OPPO Reno 11', 'OPPO Reno 12', 'OPPO Reno 13'
        ],
        Vivo: [
            'Vivo Y16', 'Vivo Y17s', 'Vivo Y27', 'Vivo Y36',
            'Vivo Y100', 'Vivo Y200', 'Vivo V23', 'Vivo V25',
            'Vivo V27', 'Vivo V29', 'Vivo V30', 'Vivo V40'
        ],
        Lainnya: []
    };

    const prices = {
        hardcase: 85000,
        softcase: 65000,
        glasscase: 110000
    };

    const materialNames = {
        hardcase: 'Hardcase Premium',
        softcase: 'Softcase Anti-Crack',
        glasscase: 'Glasscase Luxury'
    };

    const brandInput = document.getElementById('phoneBrand');
    const modelSelect = document.getElementById('phoneModel');
    const otherModel = document.getElementById('otherModel');

    const previewWrap = document.getElementById('previewWrap');
    const previewCase = document.getElementById('previewCase');
    const previewText = document.getElementById('previewCustomText');
    const previewDesignName = document.getElementById('previewDesignName');
    const previewPhoneName = document.getElementById('previewPhoneName');

    const customText = document.getElementById('customText');
    const customFont = document.getElementById('customFont');
    const customTextColor = document.getElementById('customTextColor');

    const summaryPhone = document.getElementById('summaryPhone');
    const summaryMaterial = document.getElementById('summaryMaterial');
    const summaryDesign = document.getElementById('summaryDesign');
    const summaryText = document.getElementById('summaryText');
    const summaryTotal = document.getElementById('summaryTotal');
    const topTotal = document.getElementById('topTotal');

    const designChoices = document.getElementById('designChoices');
    const message = document.getElementById('studioMessage');

    let selectedDesign = 'marble';

    function rupiah(number) {
        return 'Rp' + Number(number).toLocaleString('id-ID');
    }

    function getBrand() {
        return brandInput.value;
    }

    function getModel() {
        return getBrand() === 'Lainnya'
            ? otherModel.value.trim()
            : modelSelect.value;
    }

    function getMaterial() {
        const selected = document.querySelector('input[name="material"]:checked');
        return selected ? selected.dataset.key : 'hardcase';
    }

    function updateModels() {
        const brand = getBrand();

        modelSelect.innerHTML = '<option value="">Pilih tipe HP</option>';

        if (brand === 'Lainnya') {
            modelSelect.hidden = true;
            otherModel.hidden = false;
            otherModel.value = '';
            otherModel.focus();
        } else {
            modelSelect.hidden = false;
            otherModel.hidden = true;
            otherModel.value = '';

            (models[brand] || []).forEach(function (model) {
                const option = document.createElement('option');
                option.value = model;
                option.textContent = model;
                modelSelect.appendChild(option);
            });
        }

        updatePhoneSummary();
    }

    function updatePhoneSummary() {
        const brand = getBrand();
        const model = getModel();

        const label = model ? brand + ' ' + model : brand + ' · Pilih tipe HP';

        summaryPhone.textContent = model || 'Belum dipilih';
        previewPhoneName.textContent = label;
    }

    function renderDesigns() {
        const brand = getBrand();
        const availableDesigns = brandDesigns[brand] || brandDesigns['Lainnya'];

        designChoices.innerHTML = '';

        availableDesigns.forEach(function (key) {
            const item = designs[key];
            if (!item) return;

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'design-option';
            button.dataset.design = key;

            const image = document.createElement('img');
            image.src = item.image;
            image.alt = item.name;

            const name = document.createElement('span');
            name.textContent = item.name;

            button.appendChild(image);
            button.appendChild(name);

            button.addEventListener('click', function () {
                selectDesign(key);
            });

            designChoices.appendChild(button);
        });

        // Pilih desain pertama yang tersedia untuk merek tersebut.
        selectDesign(availableDesigns[0]);
    }

    function selectDesign(key) {
        const item = designs[key];
        if (!item) return;

        selectedDesign = key;

        previewCase.src = item.image;
        previewCase.alt = 'Preview ' + item.name;
        previewDesignName.textContent = item.name;
        summaryDesign.textContent = item.name;

        document.querySelectorAll('.design-option').forEach(function (button) {
            button.classList.toggle('active', button.dataset.design === key);
        });

        updateCartFields();
    }

    function updateMaterial() {
        const material = getMaterial();

        document.querySelectorAll('.material-choice').forEach(function (label) {
            const radio = label.querySelector('input');
            label.classList.toggle('active', radio.checked);
        });

        previewWrap.classList.remove(
            'preview-hardcase',
            'preview-softcase',
            'preview-glasscase'
        );
        previewWrap.classList.add('preview-' + material);

        const price = prices[material];

        summaryMaterial.textContent = materialNames[material];
        summaryTotal.textContent = rupiah(price);
        topTotal.textContent = rupiah(price);

        updateCartFields();
    }

    function updateCustomText() {
        const text = customText.value.trim();

        previewText.textContent = text || '';
        previewText.style.color = customTextColor.value;
        previewText.style.fontFamily = customFont.value;

        summaryText.textContent = text || 'Tidak ada';

        updateCartFields();
    }

    function updateCartFields() {
        const material = getMaterial();
        const item = designs[selectedDesign];

        document.getElementById('cartPhoneBrand').value = getBrand();
        document.getElementById('cartPhoneModel').value = getModel();
        document.getElementById('cartMaterial').value = materialNames[material];
        document.getElementById('cartCustomText').value = customText.value.trim();
        document.getElementById('cartCustomTextColor').value = customTextColor.value;
        document.getElementById('cartDesign').value = selectedDesign;
        document.getElementById('cartDesignName').value = item ? item.name : '';
        document.getElementById('cartImage').value = item ? item.image : '';
    }

    // Klik merek HP
    document.querySelectorAll('.brand-choice').forEach(function (button) {
        button.addEventListener('click', function () {
            document.querySelectorAll('.brand-choice').forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');
            brandInput.value = this.dataset.brand;

            updateModels();
            renderDesigns();
            updatePhoneSummary();

            message.classList.add('d-none');
        });
    });

    // Perubahan model HP
    modelSelect.addEventListener('change', function () {
        updatePhoneSummary();
        updateCartFields();
    });

    otherModel.addEventListener('input', function () {
        updatePhoneSummary();
        updateCartFields();
    });

    // Perubahan bahan
    document.querySelectorAll('input[name="material"]').forEach(function (radio) {
        radio.addEventListener('change', updateMaterial);
    });

    // Perubahan tulisan
    customText.addEventListener('input', updateCustomText);
    customFont.addEventListener('change', updateCustomText);
    customTextColor.addEventListener('input', updateCustomText);

    // Tombol reset
    document.getElementById('resetButton').addEventListener('click', function () {
        brandInput.value = 'Apple';

        document.querySelectorAll('.brand-choice').forEach(function (button) {
            button.classList.toggle('active', button.dataset.brand === 'Apple');
        });

        document.getElementById('hardcase').checked = true;
        customText.value = '';
        customFont.value = 'Georgia';
        customTextColor.value = '#172334';

        updateModels();
        renderDesigns();
        updateMaterial();
        updateCustomText();

        message.classList.add('d-none');
    });

    // Validasi sebelum mengirim ke keranjang
    document.getElementById('customCartForm').addEventListener('submit', function (event) {
        const model = getModel();

        if (!model) {
            event.preventDefault();

            message.textContent = 'Silakan pilih atau masukkan tipe HP terlebih dahulu.';
            message.classList.remove('d-none');

            if (getBrand() === 'Lainnya') {
                otherModel.focus();
            } else {
                modelSelect.focus();
            }

            return;
        }

        updateCartFields();
    });

    // Inisialisasi awal
    updateModels();
    renderDesigns();
    updateMaterial();
    updateCustomText();
});
