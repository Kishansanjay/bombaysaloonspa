@extends('admin.layout.app')
@section('content')
    <div class="wrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8">
                    <h4 class="page-title mb-1">Blogs</h4>
                    <p class="text-muted mb-0" style="font-size: 13.5px;">
                        Filter, manage, and publish blog articles across categories.
                    </p>
                </div>
                <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                    <a href="{{ route('blog.create') }}" id="ModalButtonId" class="btn btn-secondary waves-effect waves-light">
                        <i class="fas fa-plus-square mr-1"></i> Add Blog
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="form-row align-items-end mb-3">
                                <div class="form-group col-md-3 mb-2 mb-md-0">
                                    <label for="blog_search" class="col-form-label">Search</label>
                                    <input type="search" name="search" id="blog_search" class="form-control"
                                        placeholder="Search title or author...">
                                </div>
                                <div class="form-group col-md-2 mb-2 mb-md-0">
                                    <label for="from_date" class="col-form-label">From Date</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" value="">
                                </div>
                                <div class="form-group col-md-2 mb-2 mb-md-0">
                                    <label for="to_date" class="col-form-label">To Date</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" value="">
                                </div>
                                <div class="form-group col-md-3 mb-2 mb-md-0">
                                    <label for="category" class="col-form-label">Category</label>
                                    <select class="form-control" name="category" id="category">
                                        <option value="">---Select Category---</option>
                                        @foreach (\App\Helper\Helper::getMainCategoryList() as $st)
                                            <option value="{{ $st->id }}">{{ $st->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-2 mb-0">
                                    <button type="button" class="btn btn-info btn-block waves-effect waves-light dateSearch">
                                        <i class="fe-search mr-1"></i> Search
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive" id="Loaddata">

                            </div>

                        </div> <!-- end card-body-->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

        </div> <!-- end container -->
    </div>
    <!-- end wrapper -->
@endsection

@section('stylesheetsection')
@endsection

@section('scriptsection')
    <script>
        var keys = {};
        $(document).keydown(function(e) {
            if (e.which == 27) {
                location.href = '{{ route('Dashboard') }}';
            }
            keys[e.which] = true;
            if (keys[18] && keys[78]) {
                location.href = '{{ route('blog.create') }}';
                delete keys[78];
                delete keys[18];
            }
        }).keyup(function(e) {
            delete keys[e.which];
        });

        $(document).on('change', '.status', function() {
            $.post('{{ route('blog.status') }}', {
                id: $(this).val(),
                _token: '{{ csrf_token() }}'
            }).fail(function() {
                $.NotificationApp.send("Error !", "Failed to update status.", "top-right", "#3b98b5", "error");
            });
        });

        var searchDebounce = null;
        function runBlogFilter(page, $btn) {
            var date1 = $("#from_date").val() || '';
            var date2 = $("#to_date").val() || '';
            var category = $("#category").val() || '';
            var search = $("#blog_search").val() || '';
            fetch_data(page || 1, 'category', [date1, date2], category, search, $btn);
        }

        $(document).on('click', '.dateSearch', function() {
            runBlogFilter(1, $(this));
        });

        $(document).on('change', '#from_date, #to_date, #category, #blog_search', function() {
            runBlogFilter(1);
        });

        $(document).on('input', '#blog_search', function() {
            clearTimeout(searchDebounce);
            searchDebounce = setTimeout(function() {
                runBlogFilter(1);
            }, 300);
        });

        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            var href = $(this).attr('href');
            if (!href || href.indexOf('page=') === -1) {
                return;
            }
            var page = href.split('page=')[1].split('&')[0];
            runBlogFilter(page);
        });

        function fetch_data(page, text, filter, category, search, $btn) {
            var originalHtml = null;
            if ($btn && $btn.length) {
                originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin mr-1"></i> Searching...');
            }

            $.ajax({
                url: "{{ route('blog.index') }}/pagination/fetch_data",
                data: {
                    page: page,
                    text: text,
                    filter: Array.isArray(filter) ? filter.join(',') : (filter || ''),
                    category: category || '',
                    search: search || ''
                },
                success: function(data) {
                    $('#Loaddata').html(data);
                },
                error: function() {
                    $.NotificationApp.send("Error !", "Failed to load blog posts.", "top-right", "#3b98b5", "error");
                },
                complete: function() {
                    if ($btn && $btn.length && originalHtml !== null) {
                        $btn.prop('disabled', false).html(originalHtml);
                    }
                }
            });
        }

        runBlogFilter(1);
    </script>
@endsection
