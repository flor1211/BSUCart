<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1">
    <title>Leo Admin Dashboard</title>


    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/staff/newstaff.css">
    

    <style>
        .main-content {
        margin-left: 280px;
        transition: margin-left 300ms;
        }

        main {
        padding: 1.5rem;
        background: #f1f5f9;
        min-height: calc(100vh - 70px);
        margin-top: 70px;
        }

        .page-header {
        display: flex;
        justify-content: space-between;
        }

        .header-actions button {
        outline: none;
        color: #fff;
        background: #5850ec;
        border: none;
        padding: 0.6rem 1rem;
        margin-left: 1rem;
        border-radius: 3px;
        font-weight: 600;
        }

        .header-actions button span {
        font-size: 1.2rem;
        margin-right: 0.6rem;
        }

        .cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-gap: 3rem;
        margin-top: 2rem;
        }

        .card-single {
        background: #fff;
        padding: 1rem;
        box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.1);
        border-radius: 2px;
        }

        .card-flex {
        display: grid;
        grid-template-columns: 70% auto;
        align-items: center;
        }

        .card-head span {
        display: block;
        text-transform: uppercase;
        color: #555;
        font-size: 0.9rem;
        }

        .card-head small {
        font-weight: 600;
        color: #555;
        }

        .card-info h2 {
        font-size: 2.2rem;
        color: #333;
        }

        .card-chart span {
        font-size: 5rem;
        }

        .card-chart.success span {
        color: seagreen;
        }

        .card-chart.danger span {
        color: tomato;
        }

        .card-chart.yellow span {
        color: orangered;
        }

        .jobs-grid {
        margin-top: 4rem;
        display: grid;
        grid-template-columns: auto 66%;
        grid-gap: 3rem;
        }

        .analytics-card {
        background: #fff;
        padding: 1.5rem;
        }

        .analytics-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 3rem;
        }

        .analytics-head span {
        font-size: 1.5rem;
        }

        .analytics-chart small {
        font-weight: 600;
        color: #555;
        display: block;
        margin-bottom: 1rem;
        }

        .chart-circle {
        height: 150px;
        width: 150px;
        border-left: 10px solid transparent;
        border-right: 10px solid #5850ec;
        border-bottom: 10px solid #5850ec;
        border-top: 10px solid #5850ec;
        display: grid;
        place-items: center;
        margin: auto;
        border-radius: 50%;
        margin-bottom: 3rem;
        }

        .analytics-card button {
        display: block;
        padding: 0.6rem 1rem;
        width: 100%;
        height: 45px;
        background: #5850ec;
        color: #fff;
        border: 1px solid #5850ec;
        border-radius: 3px;
        }

        .jobs h2 small {
        color: #5850ec;
        font-weight: 600;
        display: inline-block;
        margin-left: 1rem;
        font-size: 0.9rem;
        }

        .jobs table {
        border-collapse: collapse;
        margin-top: 1rem;
        overflow-x: auto;
        }

        span.indicator {
        background: #c9f7f5;
        height: 15px;
        width: 15px;
        border-radius: 50%;
        }

        span.indicator.even {
        background: #fff4de;
        height: 15px;
        width: 15px;
        border-radius: 50%;
        }

        .jobs table td div {
        background: #fff;
        margin-bottom: 0.8rem;
        height: 60px;
        display: flex;
        align-items: center;
        padding: 0.5rem;
        font-size: 0.85rem;
        color: #444;
        font-weight: 500;
        }

        table button {
        background: #8da2fb;
        color: midnightblue;
        border: 1px solid #8da2fb;
        padding: 0.5rem;
        border-radius: 3px;
        }

        .table-responsive {
        overflow: auto;
        }

        @media only screen and (max-width: 1124px) {

        .main-content {
            margin-left: 0;
        }

        header {
            left: 0;
            width: 100%;
        }

        .cards {
            grid-template-columns: repeat(2, 1fr);
        }
        }


        @media only screen and (max-width: 768px) {
        .cards {
            grid-template-columns: 100%;
        }

        .jobs-grid {
            grid-template-columns: 100%;
        }

        .page-header {
            display: block;
        }

        .header-actions {
            margin-top: 1rem;
            text-align: right;
        }

        header,
        main {
            margin-left: 0 !important;
            width: 100% !important;
            left: 0 !important;
        }

        .main-content {
            margin-left: 0 !important;
        }
        }


        /* --- Mobile behavior fix --- */
        @media only screen and (max-width: 1124px) {
            header {
                left: 0;
                width: 100%;
            }

            main {
                margin-left: 0;
            }
        }

    </style>
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <header>
    <div class="menu-toggle">
      <label for="sidebar-toggle">
        <i class="bi bi-list"></i>
      </label>
    </div>

    <div class="header-icons">
      <span class="las la-search"></span>
      <span class="las la-bookmark"></span>
      <span class="las la-sms"></span>
    </div>
  </header>

  <main>
    <div class="page-header">
      <div>
        <h1>Analytics Dashboard</h1>
        <small>Monitor key metrics. Check reporting and review insights</small>
      </div>

      <div class="header-actions">
        <button>
          <span class="las la-file-export"></span>
          Export
        </button>
        <button>
          <span class="las la-tools"></span>
          Settings
        </button>
      </div>
    </div>

    <div class="cards">
      <div class="card-single">
        <div class="card-flex">
          <div class="card-info">
            <div class="card-head">
              <span>Purchases</span>
              <small>Number of purchases</small>
            </div>
            <h2>17,663</h2>
            <small>2% less purchase</small>
          </div>
          <div class="card-chart danger">
            <span class="las la-chart-line"></span>
          </div>
        </div>
      </div>

      <div class="card-single">
        <div class="card-flex">
          <div class="card-info">
            <div class="card-head">
              <span>Refunds</span>
              <small>Value of refunded orders</small>
            </div>
            <h2>$4,523.11</h2>
            <small>10% less refund</small>
          </div>
          <div class="card-chart success">
            <span class="las la-chart-line"></span>
          </div>
        </div>
      </div>

      <div class="card-single">
        <div class="card-flex">
          <div class="card-info">
            <div class="card-head">
              <span>Unique Visitors</span>
              <small>Number of visitors</small>
            </div>
            <h2>46,085</h2>
            <small>2% less visitors</small>
          </div>
          <div class="card-chart yellow">
            <span class="las la-chart-line"></span>
          </div>
        </div>
      </div>
    </div>

        <div class="jobs-grid">
      <div class="analytics-card">
        <div class="analytics-head">
          <h3>Actions needed</h3>
          <span class="las la-ellipsis-h"></span>
        </div>

        <div class="analytics-chart">
          <div class="chart-circle">
            <h1>74%</h1>
          </div>

          <div class="analytics-note">
            <small>Note: Current sprint requires stakeholders meeting to reach conclusion</small>
          </div>
        </div>

        <div class="analytics-btn">
          <button>Generate report</button>
        </div>
      </div>

      <div class="jobs">
        <h2>Jobs <small>See all jobs</small><span class="las la-arrow-right"></span></h2>

        <div class="table-responsive">
          <table width="100%">
            <tbody>
              <tr>
                <td>
                  <div><span class="indicator even"></span></div>
                </td>
                <td>
                  <div>Customer experience designer</div>
                </td>
                <td>
                  <div>Design</div>
                </td>
                <td>
                  <div>Copenhagen Dk.</div>
                </td>
                <td>
                  <div>Posted 6 days ago</div>
                </td>
                <td>
                  <div><button>8 applicants</button></div>
                </td>
              </tr>

              <tr>
                <td>
                  <div><span class="indicator even"></span></div>
                </td>
                <td>
                  <div>Software developer</div>
                </td>
                <td>
                  <div>Development</div>
                </td>
                <td>
                  <div>Copenhagen Dk.</div>
                </td>
                <td>
                  <div>Posted 6 days ago</div>
                </td>
                <td>
                  <div><button>8 applicants</button></div>
                </td>
              </tr>

            <tr>
                <td>
                  <div><span class="indicator even"></span></div>
                </td>
                <td>
                  <div>Software developer</div>
                </td>
                <td>
                  <div>Development</div>
                </td>
                <td>
                  <div>Copenhagen Dk.</div>
                </td>
                <td>
                  <div>Posted 6 days ago</div>
                </td>
                <td>
                  <div><button>3 applicants</button></div>
                </td>
              </tr>

              <tr>
                <td>
                  <div><span class="indicator even"></span></div>
                </td>
                <td>
                  <div>UI/UX Designer</div>
                </td>
                <td>
                  <div>Design</div>
                </td>
                <td>
                  <div>Copenhagen Dk.</div>
                </td>
                <td>
                  <div>Posted 3 days ago</div>
                </td>
                <td>
                  <div><button>5 applicants</button></div>
                </td>
              </tr>

              <tr>
                <td>
                  <div><span class="indicator even"></span></div>
                </td>
                <td>
                  <div>Frontend Developer</div>
                </td>
                <td>
                  <div>Development</div>
                </td>
                <td>
                  <div>Copenhagen Dk.</div>
                </td>
                <td>
                  <div>Posted 1 day ago</div>
                </td>
                <td>
                  <div><button>8 applicants</button></div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <div>
    <label for="sidebar-toggle"></label>
  </div>
</body>
</html>

