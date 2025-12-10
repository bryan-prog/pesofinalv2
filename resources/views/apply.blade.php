<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Favicon -->
  <link rel="icon" href="{{ asset('assets/img/sjc.png') }}" type="image/png">

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>PESO San Juan – Apply</title>

  <!-- Scripts -->
  <script src="{{ asset('js/app.js') }}" defer></script>

  <!-- Fonts -->
  <link rel="dns-prefetch" href="//fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

  <!-- CSS -->
  <link href="{{ asset('css/login.css') }}" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/argon.css?v=1.1.0') }}" type="text/css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700;900&display=swap');

    body{
      background-color: #d0c4bf; /* close to screenshot background */
      font-family: 'Poppins', sans-serif !important;
    }
    .app-shell{
      max-width: 1160px;
      margin: 30px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 12px 30px rgba(0,0,0,.15);
      overflow: hidden;
    }
    .app-header{
      padding: 20px 28px 10px;
      border-bottom: 4px solid #e9a9a9; /* subtle red line like screenshot */
    }
    .app-header h3{
      margin: 0;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .app-content{
      padding: 22px;
      min-height: 540px;
    }
    .policy-card{
      border: 1px solid #e6e6e6;
      border-radius: 6px;
      margin: 28px auto;
      max-width: 820px;
      background: #fff;
    }
    .policy-card .card-header{
      background: #f7f7f7;
      padding: 12px 16px;
      font-weight: 600;
      border-bottom: 1px solid #ececec;
    }
    .policy-card .card-body{
      padding: 18px 16px;
    }
    .btn-ack{
      background: #d9534f;
      color: #fff;
      border: none;
      padding: 7px 14px;
      font-size: .875rem;
      border-radius: 4px;
    }
    .btn-ack i{ margin-right: 6px; }

    /* Floating red button (bottom-left) */
    .fab-npc{
      position: fixed;
      left: 80px;
      bottom: 95px;
      width: 84px;
      height: 84px;
      border-radius: 50%;
      background: #c82333;
      box-shadow: 0 18px 32px rgba(0,0,0,.28);
      display: grid;
      place-items: center;
      z-index: 10;
    }
    .fab-npc img{ width: 64px; height: 64px; border-radius: 50%; }

    /* Footer bar */
    .app-footer{
      background: #2d2d2d;
      color: #d6d6d6;
      padding: 14px 22px;
      display: flex;
      justify-content: flex-end;
      gap: 28px;
      font-size: .85rem;
    }

    @media (max-width: 768px){
      .app-shell{ margin: 10px; }
      .fab-npc{ left: 24px; bottom: 24px; }
    }
  </style>
</head>

<body>
  <div class="app-shell">
    <!-- Header -->
    <div class="app-header">
      <h3>
        <img src="{{ asset('assets/img/logo.png') }}" alt="PESO" style="width:30px; height:30px;">
        PESO San Juan
      </h3>
    </div>

    <!-- Content -->
    <div class="app-content">
      <!-- Policy #1 (Filipino) -->
      <div class="policy-card">
        <div class="card-header">Policy Disclaimer</div>
        <div class="card-body">
          <p class="mb-3" style="max-width: 640px;">
            Pinahihintulutan ko ang PESO-San Juan na magamit ang aking mga personal na impormasyon tulad ng pangalan,
            e-mail, telepono at iba pang impormasyon na aking ibinahagi upang gamitin para sa oportunidad sa trabaho.
          </p>
          <button type="button" class="btn-ack">
            <i class="ni ni-check-bold"></i> SUMASANG-AYON
          </button>
        </div>
      </div>

      <!-- Policy #2 (English) -->
      <div class="policy-card">
        <div class="card-header">Policy Disclaimer</div>
        <div class="card-body">
          <p class="mb-3" style="max-width: 640px;">
            I hereby allow PESO-San Juan to use/post my contact details, name, e-mail, cellphone/landline numbers,
            and other information I provided which will be used for employment opportunities.
          </p>
          <button type="button" class="btn-ack">
            <i class="ni ni-check-bold"></i> AGREE
          </button>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="app-footer">
      <span>Copyright © 2025</span>
      <a href="#" style="color:#d6d6d6; text-decoration:underline;">Privacy Policy</a>
      <span>Information and Communications Technology Office</span>
    </div>
  </div>

  <!-- Floating NPC button (with same modal as login, optional) -->
  <a class="fab-npc" href="#" data-toggle="modal" data-target="#npcmodal">
    <img src="{{ asset('assets/img/npc-2.png') }}" alt="NPC">
  </a>

  <div class="modal fade" id="npcmodal" tabindex="-1" role="dialog" aria-labelledby="npcLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header" style="padding:10px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body p-0">
          <img src="{{ asset('assets/img/npc_2025.png') }}" style="width:100%;" alt="NPC">
        </div>
      </div>
    </div>
  </div>

  <!-- JS (same stack you used on login) -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>
</html>
