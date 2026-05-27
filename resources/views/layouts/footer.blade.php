<!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="text-center"> © 2025 The VAT Consultant. All Rights Reserved. </div>
                        </div>

                    </div>
                </div>
				
            </footer>

        </div>

    </div>

    <style>
        .chart-container {
            width: 300px;
            margin: auto;
            position: relative;
        }

        .chart-center-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            transition: color 0.3s ease;
        }

        .chart-center-text h2 {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
        }

        .chart-center-text p {
            margin: 0;
            font-size: 1.2rem;
            font-weight: bold;
        }
    </style>
    <script>
        const centerText = document.getElementById('centerText');
        const ctx = document.getElementById('myDoughnutChart').getContext('2d');

        const colors = ['#E94B64', '#3182E4', '#00C2A8']; // Red, Blue, Green
        const names = ['Vat Registration', 'Corporate Tax', 'Accounting'];
        const values = [30, 20, 50];

        const myDoughnutChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Red', 'Blue', 'Green'],
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 10
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                onHover: (event, chartElement) => {
                    if (chartElement.length) {
                        const index = chartElement[0].index;
                        centerText.style.color = colors[index];
                        centerText.querySelector('h2').textContent = names[index];
                        centerText.querySelector('p').textContent = values[index];
                    } else {
                        // Reset to default when not hovering
                        centerText.style.color = '#E94B64';
                        centerText.querySelector('h2').textContent = 'Vat Registration';
                        centerText.querySelector('p').textContent = '30';
                    }
                }
            }
        });

        // Set initial color
        centerText.style.color = '#E94B64';
    </script>

    <script src="{{ asset('public/assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/app.js') }}"></script>

    <!-- Jquery Sparkline Chart  -->
    <script src="{{ asset('public/assets/libs/jquery-sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Jquery-knob Chart Js-->
    <script src="{{ asset('public/assets/libs/jquery-knob/jquery.knob.min.js') }}"></script>

    <!-- Morris Chart Js-->
    <script src="{{ asset('public/assets/libs/morris.js/morris.min.js') }}"></script>

    <script src="{{ asset('public/assets/libs/raphael/raphael.min.js') }}"></script>

    <!-- Dashboard init-->
    <script src="{{ asset('public/assets/js/pages/dashboard.js') }}"></script>
    
    
    <style>
    .drop-zone {
      border: 2px dashed #fffdf2;
      border-radius: 0.75rem;
      padding: 2rem;
      text-align: center;
      background-color: #fffdf2;
      cursor: pointer;
      transition: border-color 0.3s;
    }
    .drop-zone:hover {
      border-color: #FEDF06;
    }
    .drop-zone i {
      font-size: 2rem;
      color: #666;
      margin-bottom: 0.5rem;
    }
    .submit-btn {
      background-color: #FEDF06;
      border: none;
      color: #000;
      font-weight: 500;
      padding: 0.75rem;
      width: 100%;
      border-radius: 0.75rem;
      transition: background 0.3s;
    }
    .submit-btn:hover {
      background-color: #FEDF06;
    }



    .upload-card {
      background: #fffdf2;
      border-radius: 0.75rem;
      padding: 1.5rem;
      /* box-shadow: 0 2px 6px rgba(0,0,0,0.08); */
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      flex-wrap: wrap;
    }
    .upload-card h5 {
      font-weight: 600;
      margin-bottom: 0.5rem;
    }
    .upload-btn {
      background-color: #FEDF06;
      border: none;
      color: #000;
      padding: 0.5rem 1rem;
      border-radius: 999px;
      font-weight: 500;
      transition: background 0.3s;
    }
    .upload-btn:hover {
      background-color: #FEDF06;
    }
    .card-content {
      flex: 1 1 70%;
    }
    .card-action {
      flex: 1 1 25%;
      text-align: right;
    }
    @media (max-width: 576px) {
      .card-action {
        text-align: left;
        margin-top: 1rem;
      }
    }
    </style>

</body>

</html>