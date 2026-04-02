<div x-data="{ 
        clickedId: null,
        init() {
            // Re-apply highlight after Livewire updates
            document.addEventListener('livewire:load', () => this.applyHighlight());
            document.addEventListener('livewire:navigated', () => this.applyHighlight());
        },
        applyHighlight() {
            if (this.clickedId) {
                const row = document.querySelector(`[data-record-id='${this.clickedId}']`);
                if (row) row.classList.add('persist-highlight');
            }
        }
    }" 
    class="fixed bottom-4 right-4 z-[9999] pointer-events-none">
    <style>
        /* SCROLL FEATURE */
        .fi-ta-content {
            max-height: 50vh !important; /* Half screen height */
            overflow-y: auto !important;
            border: 2px solid #3b7a85 !important;
            scrollbar-width: thin !important;
            scrollbar-color: #3b7a85 #fdf6e3 !important;
        }
        
        /* IMPORT EXCEL BUTTON (Matches Image) */
        .import-excel-button {
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            transition: all 0.2s ease !important;
        }
        .import-excel-button:hover {
            background-color: #2d5e66 !important;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        }
        .import-excel-button svg {
            background-color: #107c41 !important; /* Excel Green */
            color: white !important;
            border-radius: 4px !important;
            padding: 1px !important;
            width: 24px !important;
            height: 24px !important;
            margin-right: 8px !important;
        }

        /* BREADCRUMBS & TITLE (Matches Image) */
        .fi-breadcrumbs {
            font-size: 0.875rem !important;
            color: #64748b !important; /* Grayish */
        }
        .fi-breadcrumbs-item-label {
            color: #64748b !important;
        }
        .fi-breadcrumbs-item-separator {
            color: #94a3b8 !important;
        }
        /* Replace breadcrumb SVG with > */
        .fi-breadcrumbs-item-separator svg {
            display: none !important;
        }
        .fi-breadcrumbs-item-separator::after {
            content: '>' !important;
            margin: 0 0.5rem !important;
            font-weight: 300 !important;
        }
        /* Custom Title Styling */
        .fi-header-heading {
            color: #0f172a !important; /* Deeper Slate-900 for better clarity */
            font-weight: 800 !important;
            font-family: 'Inter', sans-serif !important;
            letter-spacing: -0.025em !important;
        }

        /* Persistent Highlight */
        .fi-ta-row.persist-highlight {
            background-color: #fde68a !important; /* Amber highlight */
            border-left: 5px solid #d97706 !important;
        }

        /* Click Logic via CSS if no JS available */
        .fi-ta-row:active {
            background-color: #fde68a !important;
        }

        /* RE-APPLYING ALL PREVIOUS STYLES */
        .fi-ta-table thead {
            position: sticky !important;
            top: 0 !important;
            z-index: 40 !important;
        }

        .fi-ta-table thead th {
            background-color: #3b7a85 !important;
            color: #ffffff !important; /* Keep white for header but increase weight */
            font-weight: 800 !important;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2) !important;
        }

        .fi-ta-row, .fi-ta-row td, .fi-ta-row th {
            color: #0f172a !important; /* Extremely clear dark text */
            font-weight: 500 !important;
        }

        .fi-ta-row:nth-child(odd) {
            background-color: #fdf6e3 !important; /* Cream */
        }

        .fi-ta-row:nth-child(even) {
            background-color: #e8f4f8 !important; /* Light Blue */
        }

        .fi-ta-row:hover {
            background-color: #d1e9ff !important;
            cursor: pointer !important;
        }
        /* MODAL CUSTOMIZATION (Matches Image) */
        .fi-modal-heading {
            color: #1e4b52 !important;
            font-family: 'Inter', sans-serif !important;
            font-weight: 800 !important;
            font-size: 1.5rem !important;
        }

        .fi-modal-close-button {
            background-color: transparent !important;
            color: #1e4b52 !important;
        }

        /* File Upload Area */
        .custom-file-upload {
            position: relative !important;
        }
        .custom-file-upload .fi-fu-file-input {
            border: 2px dashed #7aa2a9 !important;
            background-color: #fdf6e3 !important;
            border-radius: 12px !important;
            background-image: url('/assets/images/upload_zone_decoration.png') !important;
            background-repeat: no-repeat !important;
            background-position: right 20px top 20px !important;
            background-size: 80px !important;
        }
        
        /* Toggle Styling */
        .custom-toggle-container {
            border: 1px solid #e5e7eb !important;
            transition: all 0.2s ease !important;
            background-color: #fafafa !important;
        }
        .custom-toggle-container:hover {
            border-color: #7aa2a9 !important;
            background-color: #f0f9fa !important;
        }

        /* Modal Footer Buttons */
        .fi-modal-footer .fi-ac-action[type="submit"] {
            background-color: #107c41 !important;
            border-radius: 8px !important;
            padding: 8px 24px !important;
            font-weight: 700 !important;
        }

        .fi-modal-footer .fi-ac-action[color="gray"] {
            background-color: white !important;
            color: #1e4b52 !important;
            border: 2px solid #e5e7eb !important;
            border-radius: 8px !important;
            padding: 8px 24px !important;
            font-weight: 700 !important;
        }

        /* Progress Bar (Simulated Style) */
        .fi-fo-progress-bar {
            height: 4px !important;
            background-color: #e5e7eb !important;
            border-radius: 9999px !important;
        }
        .fi-fo-progress-bar-fill {
            background-color: #107c41 !important;
        }
    </style>

    <script>
        document.addEventListener('click', function (e) {
            const row = e.target.closest('.fi-ta-row');
            if (row) {
                // Clear all previous highlights
                document.querySelectorAll('.fi-ta-row').forEach(r => r.classList.remove('persist-highlight'));
                // Add highlight to current row
                row.classList.add('persist-highlight');
            }
        });
    </script>
</div>
