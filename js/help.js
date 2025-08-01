const input = document.getElementById('autocomplete-input');
const list = document.getElementById('autocomplete-list');
const autocomplete = input.closest('.autocomplete')
let url = input.getAttribute('data-url')

let selectedElementIndex = -1;
let timeoutId;

function filterAutocomplete() {
    clearTimeout(timeoutId); // Очищаем предыдущий таймер, если существует

    const query = input.value.toLowerCase();

    if (!query || query === '') {
        list.innerHTML = '';
        autocomplete.classList.remove('open')
        return
    }


    //https://api.example.com/countries?query=${query}
    const requestUrl = url + '?query=' + query

    timeoutId = setTimeout(() => {
        fetch(requestUrl)
            .then(response => response.json())
            .then(data => {

                let filteredElements = data.map(item => {
                    if (typeof item === 'string' || item instanceof String) {
                        return item
                    } else if ('name' in item) {
                        return item.name
                    }
                })

                if (filteredElements.length > 0) {
                    autocomplete.classList.add('open')
                }

                list.innerHTML = '';
                filteredElements.forEach((item, index) => {
                    const listItem = document.createElement('li');
                    listItem.textContent = item;
                    listItem.addEventListener('click', () => {
                        input.value = item;
                        list.innerHTML = '';
                        autocomplete.classList.remove('open')
                    });
                    list.appendChild(listItem);

                    listItem.addEventListener('mouseover', () => {
                        selectedElementIndex = index;
                        setActiveElement();
                    });
                });

                selectedElementIndex = -1;
            })
            .catch(error => {
                console.log(error);
                list.innerHTML = '';
            });
    }, 200);
}

function setActiveElement() {
    const elementItems = list.querySelectorAll('li');

    elementItems.forEach((item, index) => {
        if (index === selectedElementIndex) {
            item.classList.add('active');
        } else {
            item.classList.remove('active');
        }
    });
}

function selectElement() {
    if (selectedElementIndex !== -1) {
        const selectedElement = list.querySelectorAll('li')[selectedElementIndex].textContent;
        input.value = selectedElement;
        list.innerHTML = '';
        autocomplete.classList.remove('open')
    }
}

function navigateList(direction) {
    const elementItems = list.querySelectorAll('li');

    if (direction === 'up') {
        selectedElementIndex = (selectedElementIndex > 0) ? selectedElementIndex - 1 : elementItems.length - 1;
    } else if (direction === 'down') {
        selectedElementIndex = (selectedElementIndex < elementItems.length - 1) ? selectedElementIndex + 1 : 0;
    }

    setActiveElement();
}

input.addEventListener('input', filterAutocomplete);

input.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowUp') {
        navigateList('up');
        event.preventDefault();
    } else if (event.key === 'ArrowDown') {
        navigateList('down');
        event.preventDefault();
    } else if (event.key === 'Enter') {
        selectElement();
    }
});

document.addEventListener('click', function (event) {
    // Проверяем, был ли клик сделан внутри открытого элемента
    if (!autocomplete.contains(event.target)) {
        // Если нет, то закрываем элемент
        list.innerHTML = '';
        autocomplete.classList.remove('open')
    }
});