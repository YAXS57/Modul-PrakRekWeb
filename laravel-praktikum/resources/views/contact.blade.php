@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="content-section">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Agbalumo&family=Concert+One&family=Poppins:wght@100;400;700&display=swap"
      rel="stylesheet"
    />

    <!-- Icon -->
    <script src="https://unpkg.com/feather-icons"></script>

    <!-- Style -->
    <link rel="stylesheet" href="css/style3.css" />
    <section class="con" id="con">
      <h2>Contact</h2>
        <div class="icon">
          <div class="insta">
            <a
              href="https://www.instagram.com/hafizhirsyad86?igsh=aGhrMjc5ODk2bmdq"
            >
              <i data-feather="instagram"></i>
            </a>
              <p>@hafizhirsyad86</p>
          </div>
          <div class="twit">
            <a href="https://x.com/PandaPoJane?t=5fTDFYFqgWaW_4Bsz90srQ&s=09">
              <i data-feather="twitter"></i>
            </a>
            <p>@PandaPoJane</p>
          </div>
          <div class="face">
            <a href="https://www.facebook.com/hafizh.akmal.399?mibextid=ZbWKwL">
              <i data-feather="facebook"></i>
            </a>
            <p>Hafizh Akmal</p>
          </div>
          <div class="wa">
            <a href="https://wa.link/7e6j12">
              <i data-feather="phone"></i>
            </a>
            <p>+6289507173854</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Icon -->
    <script>
      feather.replace();
    </script>
    </div>
@endsection