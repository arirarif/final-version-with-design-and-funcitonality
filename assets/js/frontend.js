/**
 * Wheels Elementor Widget - Frontend JS
 * Simple form handling for tire filter with radio button validation
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('wheels-filter-form');

        if (!form) {
            return;
        }

        // Remove empty parameters before submit
        form.addEventListener('submit', function(e) {
            // Handle select dropdowns
            var selects = this.querySelectorAll('select');
            selects.forEach(function(select) {
                if (!select.value || select.value === '') {
                    select.removeAttribute('name');
                }
            });

            // Handle radio buttons - remove if none is selected
            var radioGroups = {};
            var radios = this.querySelectorAll('input[type="radio"]');
            radios.forEach(function(radio) {
                if (!radioGroups[radio.name]) {
                    radioGroups[radio.name] = [];
                }
                radioGroups[radio.name].push(radio);
            });

            // Check each radio group and remove name if none selected
            Object.keys(radioGroups).forEach(function(groupName) {
                var hasChecked = radioGroups[groupName].some(function(radio) {
                    return radio.checked;
                });
                if (!hasChecked) {
                    radioGroups[groupName].forEach(function(radio) {
                        radio.removeAttribute('name');
                    });
                }
            });
        });
    });
})();
