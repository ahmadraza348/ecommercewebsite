<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="../">
    <meta charset="utf-8">
    <meta name="author" content="Softnio">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description"
        content="A powerful and conceptual apps base dashboard template that especially build for developers and programmers.">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="{{ asset('/admin/images/favicon.png') }}">
    <!-- Page Title  -->
    <title>
        @yield('title', 'Dashboard')
    </title>
    <!-- StyleSheets  -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('/admin/assets/css/dashlite.css?ver=3.1.2') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('/admin/assets/css/theme.css?ver=3.1.2') }}">

    {{-- for  ckeywords input field creation --}}
    <script src="https://unpkg.com/@yaireo/tagify"></script>

    {{-- toaster --}}
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    {{-- toaster --}}

    {{-- for summernote --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link href="https://transloadit.edgly.net/releases/uppy/v1.6.0/uppy.min.css" rel="stylesheet">

    @stack('styles')
</head>

<body class="nk-body bg-lighter npc-general has-sidebar ">
    <div class="nk-app-root">@include('sweetalert::alert')


        <div class="nk-main ">
            @include('admin.layouts.sidebar')
            <div class="nk-wrap ">
                @include('admin.layouts.header')
                @yield('content')
                @include('admin.layouts.footer')
            </div>
        </div>
    </div>



    <script src="{{ asset('/admin/assets/js/bundle.js?ver=3.1.2') }}"></script>
    <script src="{{ asset('/admin/assets/js/scripts.js?ver=3.1.2') }}"></script>
    {{-- <script src="{{ asset('/admin/assets/js/charts/gd-default.js?ver=3.1.2') }}"></script> --}}


    <link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link type="text/css" rel="stylesheet" href="http://example.com/image-uploader.min.css">

    {{-- for summernote --}}
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $('#summernote').summernote({
            tabsize: 2,
            height: 100
        });
    </script>

    <script>
        @if (Session::has('message'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true,

            }
            toastr.success("{{ session('message') }}");
        @endif

        @if (Session::has('error'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.error("{{ session('error') }}");
        @endif

        @if (Session::has('info'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.info("{{ session('info') }}");
        @endif

        @if (Session::has('warning'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.warning("{{ session('warning') }}");
        @endif
    </script>


    <script>
        // Automaticallu create category slug
        $(document).ready(function() {
            // Function to generate slug from category name
            function generateSlug(text) {
                return text
                    .toLowerCase()
                    .replace(/ /g, "-")
                    .replace(/[^\w-]+/g, "");
            }
            // Update the slug field when the category name changes
            $("#AutoCategoryName").on("input", function() {
                var categoryName = $(this).val();
                var slug = generateSlug(categoryName);
                $("#AutoCategorySlug").val(slug);
            });
        });
    </script>


    <script>
        // gallery preview images

        document
            .getElementById("gallery-upload")
            .addEventListener("change", function(e) {
                var imagePreview = document.getElementById("gallery-preview");
                imagePreview.innerHTML = ""; // Clear previous preview

                var files = e.target.files;
                for (var i = 0; i < files.length; i++) {
                    var file = files[i];
                    var reader = new FileReader();
                    reader.onload = (function(file) {
                        return function(e) {
                            var img = document.createElement("img");
                            img.setAttribute("src", e.target.result);
                            img.setAttribute("class", "img-fluid");
                            img.setAttribute("width", "100");
                            img.setAttribute("height", "100");
                            imagePreview.appendChild(img);
                        };
                    })(file);
                    reader.readAsDataURL(file);
                }
            });

        //gallery preview images
    </script>

    <script>
        var input = document.getElementById("keywordInput");
        new Tagify(input, {
            enforceWhitelist: false,
            whitelist: [],
            maxTags: 5,
            callbacks: {
                add: function(e) {
                    console.log("Added keyword:", e.detail.data.value);
                },
                remove: function(e) {
                    console.log("Removed keyword:", e.detail.data.value);
                },
            },
        });

        var productTagsInput = document.getElementById("productTagsInput");
        new Tagify(productTagsInput, {
            enforceWhitelist: false,
            whitelist: [],
            maxTags: 5,
            callbacks: {
                add: function(e) {
                    console.log("Added keyword:", e.detail.data.value);
                },
                remove: function(e) {
                    console.log("Removed keyword:", e.detail.data.value);
                },
            },
        });

        const form = document.getElementById("my-form");
        const textarea = document.getElementById("meta-description");
        const charCount = document.getElementById("char-count");
        const errorMessage = document.getElementById("error-message");
        const minLength = 120;
        const maxLength = 150;

        textarea.addEventListener("input", function() {
            const textLength = textarea.value.length;
            charCount.textContent = textLength + "/" + maxLength + " characters";

            if (textLength > maxLength) {
                textarea.value = textarea.value.substring(0, maxLength);
                charCount.textContent = maxLength + "/" + maxLength + " characters";
            }
        });

        form.addEventListener("submit", function(event) {
            const textLength = textarea.value.trim().length; // Trim leading/trailing whitespaces
            if (
                textLength !== 0 &&
                (textLength < minLength || textLength > maxLength)
            ) {
                event.preventDefault(); // Prevent form submission

                errorMessage.textContent =
                    "Meta description should be between 120 and 150 characters long.";
                errorMessage.style.display = "block"; // Show the error message
            }
        });
    </script>

    {{-- order chart --}}



    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <script src="{{ asset('/admin/assets/js/custom.js') }}"></script>
    <script src="https://transloadit.edgly.net/releases/uppy/v1.6.0/uppy.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('scripts')
</body>

</html>
