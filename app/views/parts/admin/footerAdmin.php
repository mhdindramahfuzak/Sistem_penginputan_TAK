<body>

     <!-- js me -->
     <script src="<?= BASEURL; ?>/dist/assets/js/app.js"></script>
     <script src="<?= BASEURL; ?>/dist/assets/js/bootstrap.js"></script>
     <script src="<?= BASEURL; ?>/dist/assets/js/mazer.js"></script>
     <script src="<?= BASEURL; ?>/dist/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
     <!-- js me -->

     <!-- datatable -->
     <script src="<?= BASEURL; ?>/dist/assets/extensions/jquery/jquery.min.js"></script>
     <script src="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.js"></script>
     <script src="<?= BASEURL; ?>/dist/assets/js/pages/datatables.js"></script>
     <!-- datatable -->

     <!-- js bootstrap -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <!-- js bootstrap -->

     <!-- chart resource -->
     <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
     <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
     <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
     <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
     <!-- chart resource -->

     <!-- line chart css -->
     <style>
          #chartdiv {
               width: 100%;
               height: 500px;
          }
     </style>
     <!-- line chart css -->

     <!-- pie chart  css -->
     <style>
          #piechartdiv {
               width: 100%;
               height: 500px;
          }
     </style>
     <!-- pie chart  css -->


     <!-- styling bar chart -->
     <script>
          am5.ready(function() {

               // Create root element
               // https://www.amcharts.com/docs/v5/getting-started/#Root_element
               var root = am5.Root.new("chartdiv");


               // Set themes
               // https://www.amcharts.com/docs/v5/concepts/themes/
               root.setThemes([
                    am5themes_Animated.new(root)
               ]);


               // Create chart
               // https://www.amcharts.com/docs/v5/charts/xy-chart/
               var chart = root.container.children.push(am5xy.XYChart.new(root, {
                    panX: true,
                    panY: true,
                    wheelX: "panX",
                    wheelY: "zoomX",
                    pinchZoomX: true
               }));

               // Add cursor
               // https://www.amcharts.com/docs/v5/charts/xy-chart/cursor/
               var cursor = chart.set("cursor", am5xy.XYCursor.new(root, {}));
               cursor.lineY.set("visible", false);


               // Create axes
               // https://www.amcharts.com/docs/v5/charts/xy-chart/axes/
               var xRenderer = am5xy.AxisRendererX.new(root, {
                    minGridDistance: 30
               });
               xRenderer.labels.template.setAll({
                    rotation: -90,
                    centerY: am5.p50,
                    centerX: am5.p100,
                    paddingRight: 15
               });

               xRenderer.grid.template.setAll({
                    location: 1
               })

               var xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, {
                    maxDeviation: 0.3,
                    categoryField: "country",
                    renderer: xRenderer,
                    tooltip: am5.Tooltip.new(root, {})
               }));

               var yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                    maxDeviation: 0.3,
                    renderer: am5xy.AxisRendererY.new(root, {
                         strokeOpacity: 0.1
                    })
               }));


               // Create series
               // https://www.amcharts.com/docs/v5/charts/xy-chart/series/
               var series = chart.series.push(am5xy.ColumnSeries.new(root, {
                    name: "Series 1",
                    xAxis: xAxis,
                    yAxis: yAxis,
                    valueYField: "value",
                    sequencedInterpolation: true,
                    categoryXField: "country",
                    tooltip: am5.Tooltip.new(root, {
                         labelText: "{valueY}"
                    })
               }));

               series.columns.template.setAll({
                    cornerRadiusTL: 5,
                    cornerRadiusTR: 5,
                    strokeOpacity: 0
               });
               series.columns.template.adapters.add("fill", function(fill, target) {
                    return chart.get("colors").getIndex(series.columns.indexOf(target));
               });

               series.columns.template.adapters.add("stroke", function(stroke, target) {
                    return chart.get("colors").getIndex(series.columns.indexOf(target));
               });


               // Set data
               var data = [{
                    country: "2023",
                    value: <?= implode($data['tahun1']); ?>
               }, {
                    country: "2024",
                    value: <?= implode($data['tahun2']); ?>
               }, {
                    country: "2025",
                    value: <?= implode($data['tahun3']); ?>
               }, {
                    country: "2026",
                    value: <?= implode($data['tahun4']); ?>
               }, {
                    country: "2027",
                    value: <?= implode($data['tahun5']); ?>
               }, {
                    country: "2028",
                    value: <?= implode($data['tahun6']); ?>
               }, {
                    country: "2029",
                    value: <?= implode($data['tahun7']); ?>
               }, {
                    country: "2030",
                    value: <?= implode($data['tahun8']); ?>
               }];

               xAxis.data.setAll(data);
               series.data.setAll(data);


               // Make stuff animate on load
               // https://www.amcharts.com/docs/v5/concepts/animations/
               series.appear(1000);
               chart.appear(1000, 100);

          }); // end am5.ready()
     </script>
     <!-- styling bar chart -->

     <!-- styling pie chart -->
     <script>
          am5.ready(function() {

               var root = am5.Root.new("piechartdiv");

               root.setThemes([
                    am5themes_Animated.new(root)
               ]);

               var chart = root.container.children.push(am5percent.PieChart.new(root, {
                    layout: root.verticalLayout,
                    innerRadius: am5.percent(50)
               }));

               var series = chart.series.push(am5percent.PieSeries.new(root, {
                    valueField: "value",
                    categoryField: "category",
                    alignLabels: false
               }));

               series.labels.template.setAll({
                    textType: "circular",
                    centerX: 0,
                    centerY: 0
               });

               // isi data chart
               series.data.setAll([{
                         value: <?= implode($data['international']) ?>,
                         category: "Internasional"
                    },
                    {
                         value: <?= implode($data['nasional']) ?>,
                         category: "Nasional"
                    },
                    {
                         value: <?= implode($data['local']) ?>,
                         category: "Lokal"
                    },
               ]);

               // legend atau info kecil kecil dibawah chart
               var legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.percent(50),
                    x: am5.percent(50),
                    marginTop: 15,
                    marginBottom: 15,
               }));

               legend.data.setAll(series.dataItems);

               series.appear(1000, 100);
          });

          
     </script>
     <!-- styling pie chart -->
</body>