@extends('admin.layouts.layout')
@section('content')
    <!-- content @s
        -->
        <div class="nk-content ">
            <div class="container-fluid">
                <div class="nk-content-inner">
                    <div class="nk-content-body">
                        <div class="nk-block-head nk-block-head-sm">
                            <div class="nk-block-between">
                                <div class="nk-block-head-content">
                                    <h3 class="nk-block-title page-title">Store Overview</h3>
                                    <div class="nk-block-des text-soft">
                                        <p>Welcome to Raza Ecommerce Store.</p>
                                    </div>
                                </div>

                            </div><!-- .nk-block-between -->
                            <div class="card card-bordered">
                                <div class="card-inner">

                                    <div class="nk-order-ovwg">
                                        <div class="row g-4 align-end">

                                            <div class="col-xxl-4">
                                                <div class="row g-4">


                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">{{ $count_category }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Total
                                                                Categories</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">{{ $count_subcategory }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Total
                                                                Sub Categories</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">{{ $count_childcategory }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Total
                                                                Child Categories</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data sell">
                                                            <div class="amount">{{ $count_brands }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Total
                                                                Brands</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data sell">
                                                            <div class="amount">{{ $active_coupon }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Active
                                                                Coupons</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data sell">
                                                            <div class="amount">{{ $total_customer }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px">
                                                                Total Customers </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">{{ $count_products }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Total
                                                                Products</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">{{ $count_featured_products }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Featured
                                                                Products</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">{{ $count_latest_products }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Latest
                                                                Products</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">{{ $count_best_products }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Best
                                                                Products</div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">{{ $count_sales_products }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Sales OFF
                                                                Products</div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data sell">
                                                            <div class="amount">{{ $count_pending_orders }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Pending
                                                                Orders</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data sell">
                                                            <div class="amount">{{ $count_delivered_orders }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Delivered
                                                                Orders</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data sell">
                                                            <div class="amount">{{ $today_Sale }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Today
                                                                Orders</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">${{ $total_revenue }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Total
                                                                Revenue</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3 col-xxl-12">
                                                        <div class="nk-order-ovwg-data buy">
                                                            <div class="amount">${{ $today_revenue }} </div>

                                                            <div class="currenct currency-usd "style="font-size:16px"> Today
                                                                Revenue</div>
                                                        </div>
                                                    </div>


                                                </div>
                                            </div><!-- .col -->
                                        </div>
                                    </div><!-- .nk-order-ovwg -->
                                </div><!-- .card-inner -->
                            </div><!-- .card -->
                        </div><!-- .nk-block-head -->

                        <div class="col-md-12 col-xxl-4">
                            <div class="card card-bordered card-full">
                                <div class="card-inner-group">
                                    <div class="card-inner">
                                        <div class="card-title-group">
                                            <div class="card-title">
                                                <h6 class="title">User Details</h6>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="card-inner card-inner-md">
                                        <div class="user-card">
                                            <canvas id="myChart" height="100%; "></canvas>

                                        </div>
                                    </div>

                                </div>
                            </div><!-- .card -->
                        </div><!-- .col -->


                        <div class="nk-block">
                            <div class="row g-gs">





                                <div class="col-md-6 col-xxl-4">
                                    <div class="card card-bordered card-full">
                                        <div class="card-inner-group">
                                            <div class="card-inner">
                                                <div class="card-title-group">
                                                    <div class="card-title">
                                                        <h6 class="title">New Users</h6>
                                                    </div>

                                                </div>
                                            </div>


                                            @foreach ($new_users as $item)
                                                <div class="card-inner card-inner-md">
                                                    <div class="user-card">
                                                        <div class="user-avatar bg-primary-dim">
                                                            <span>{{ strtoupper(substr($item->name, 0, 1)) }}</span>
                                                        </div>
                                                        <div class="user-info">
                                                            <span class="lead-text">{{ $item->name }}</span>
                                                            <span class="sub-text">{{ $item->email }}</span>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endforeach

                                        </div>
                                    </div><!-- .card -->
                                </div><!-- .col -->

                                <div class="col-md-6 col-xxl-4">
                                    <div class="card card-bordered card-full">
                                        <div class="card-inner-group">
                                            <div class="card-inner">
                                                <div class="card-title-group">
                                                    <div class="card-title">
                                                        <h6 class="title">Order Details</h6>
                                                    </div>
                                                    <div class="card-tools">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-inner card-inner-md">
                                                <div class="user-card">
                                                    <div id="ordersChart" style="height:100%;"></div>

                                                </div>
                                            </div>

                                        </div>
                                    </div><!-- .card -->
                                </div>





                                <div class="col-xxl-8">
                                    <div class="card card-bordered card-full">
                                        <div class="card-inner">
                                            <div class="card-title-group">
                                                <div class="card-title">
                                                    <h6 class="title"><span class="me-2">Recent Orders</span> <a
                                                            href="{{ route('admin.order.show') }}"
                                                            class="link d-none d-sm-inline">See Details</a>
                                                    </h6>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="card-inner p-0 border-top">
                                            <div class="nk-tb-list nk-tb-orders">
                                                <div class="nk-tb-item nk-tb-head">
                                                    <div class="nk-tb-col tb-col-sm"><span>Customer</span>
                                                    </div>
                                                    <div class="nk-tb-col tb-col-sm"><span>Country</span>
                                                    </div>
                                                    <div class="nk-tb-col tb-col-md"><span>Date</span></div>
                                                    <div class="nk-tb-col"><span>Amount</span></div>
                                                    <div class="nk-tb-col"><span class="d-none d-sm-inline">Status</span>
                                                    </div>
                                                    <div class="nk-tb-col"><span>&nbsp;</span></div>
                                                </div>

                                                @foreach ($order_transaction->take(10) as $item)
                                                    <div class="nk-tb-item">

                                                        <div class="nk-tb-col tb-col-sm">
                                                            <div class="user-card">
                                                                <div class="user-avatar user-avatar-sm bg-purple">
                                                                    <span>
                                                                        @php
                                                                            $firstInitial = strtoupper(substr($item->first_name, 0, 1));
                                                                            $lastInitial = strtoupper(substr($item->last_name, 0, 1));
                                                                        @endphp
                                                                        {{ $firstInitial . $lastInitial }}
                                                                    </span>
                                                                </div>
                                                                <div class="user-name">
                                                                    <span class="tb-lead">{{ $item->first_name }}
                                                                        {{ $item->last_name }}</span>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="nk-tb-col tb-col-md">
                                                            <span class="tb-sub">{{ ucwords($item->country) }}</span>
                                                        </div>
                                                        <div class="nk-tb-col tb-col-md">
                                                            <span
                                                                class="tb-sub">{{ date('d M Y', strtotime($item->created_at)) }}</span>
                                                        </div>

                                                        <div class="nk-tb-col">
                                                            <span class="tb-sub tb-amount">${{ $item->grand_total }}
                                                            </span>
                                                        </div>
                                                        <div class="nk-tb-col">
                                                            @if ($item->order_status == 0)
                                                                <span
                                                                    class="badge badge-dot badge-dot-xs bg-success">Delivered</span>
                                                            @else
                                                                <span
                                                                    class="badge badge-dot badge-dot-xs bg-danger">Pending</span>
                                                            @endif
                                                        </div>

                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>
                                        <div class="card-inner-sm border-top text-center d-sm-none">
                                            <a href="#" class="btn btn-link btn-block">See History</a>
                                        </div>
                                    </div><!-- .card -->
                                </div><!-- .col -->




                            </div><!-- .row -->
                        </div><!-- .nk-block -->
                    </div>
                </div>
            </div>
        </div>
        <!-- content @e -->

        @push('scripts')
            <script type="text/javascript">
                var labels = {{ Js::from($labels) }};
                var users = {{ Js::from($values) }};

                const data = {
                    labels: labels,
                    datasets: [{
                        label: 'Users ',
                        backgroundColor: '#1ee0ac',
                        borderColor: '#1ee0ac',
                        data: users,
                    }]
                };

                const config = {
                    type: 'line',
                    data: data,

                    options: {
                        responsive: true,
                        maintainAspectRatio: false, // Set this to false for responsiveness
                    }

                };

                const myChart = new Chart(
                    document.getElementById('myChart'),
                    config
                );
            </script>


            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const data = @json($ordersByCountry);

                    google.charts.load('current', {
                        'packages': ['corechart']
                    });
                    google.charts.setOnLoadCallback(drawChart);

                    function drawChart() {
                        var chartData = new google.visualization.DataTable();
                        chartData.addColumn('string', 'Country');
                        chartData.addColumn('number', 'Total Orders');

                        data.forEach(item => {
                            chartData.addRow([item.country, item.total_orders]);
                        });

                        var options = {
                            title: 'Orders by Country',
                            height: 400,
                            chartArea: {
                                width: '80%',
                                height: '70%'
                            },
                            legend: {
                                position: 'top'
                            },
                            pieSliceText: 'percentage', // This will display the percentage of each slice
                        };

                        var chart = new google.visualization.PieChart(document.getElementById('ordersChart'));
                        chart.draw(chartData, options);
                    }
                });
            </script>
        @endpush
    @endsection
