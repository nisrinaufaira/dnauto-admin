import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import DataTable from 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

window.DataTable = DataTable;

document.addEventListener('DOMContentLoaded', () => {
    const tables = document.querySelectorAll('.datatable');
    tables.forEach(table => {
        new DataTable(table, {
            // Disable features that might conflict with Laravel pagination if needed
            // For now, we enable standard features but can be customized per table via data-attributes if needed
            paging: !table.classList.contains('no-paging'), 
            searching: !table.classList.contains('no-search'),
            info: !table.classList.contains('no-info'),
            lengthChange: !table.classList.contains('no-length'),
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
            }
        });
    });
});
