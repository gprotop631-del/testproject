(function () {
    'use strict';

    function filterFields() {
        var select = document.querySelector('select[name="type_val"]');
        if (!select) {
            console.warn('[testlist-filter] select[name="type_val"] not found');
            return;
        }

        var selectedValue = select.value;
        // console.log('selected', selectedValue);

        var namedElements = document.querySelectorAll('[name]');

        namedElements.forEach(function (element) {
            var name = element.getAttribute('name') || '';

            if (element === select) {
                return;
            }

            var parent = element.closest('p');

            // tut kostyl, potom peredelat
            if (name.indexOf(selectedValue) !== -1) {
                if (parent) {
                    parent.style.display = 'block';
                } else {
                    element.style.display = 'block';
                }
            } else {
                if (parent) {
                    parent.style.display = 'none';
                } else {
                    element.style.display = 'none';
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            var select = document.querySelector('select[name="type_val"]');
            if (select) {
                select.addEventListener('change', filterFields);
                filterFields();
            }
        });
    } else {
        var select = document.querySelector('select[name="type_val"]');
        if (select) {
            select.addEventListener('change', filterFields);
            filterFields();
        }
    }
})();