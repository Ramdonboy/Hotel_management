<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/public">
    @include('home.css')

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style type="text/css">
        label {
            display: inline-block;
            width: 200px;
        }

        input {
            width: 100%;
        }

        .room-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
        }
    </style>
</head>

<body class="main-layout">

<!-- Loader -->
<div class="loader_bg">
    <div class="loader">
        <img src="images/loading.gif" alt="#">
    </div>
</div>

<!-- Header -->
<header>
    @include('home.header')
</header>

<!-- Room Section -->
<div class="our_room">
    <div class="container">

        <!-- Title -->
        <div class="row">
            <div class="col-md-12">
                <div class="titlepage">
                    <h2>Our Room</h2>
                    <p>Lorem Ipsum available, but the majority have suffered</p>
                </div>
            </div>
        </div>

        <!-- CONTENT ROW -->
        <div class="row">

            <!-- LEFT SIDE (ROOM DETAILS) -->
            <div class="col-md-8">
                <div class="room">
                    <div class="room_img">
                        <figure>
                            <img src="/room/{{ $room->image }}" class="img-fluid room-img" alt="#">
                        </figure>
                    </div>

                    <div class="bed_room">
                        <h2>{{ $room->room_title }}</h2>

                        <p style="padding:12px;">
                            {{ $room->description }}
                        </p>

                        <h4 style="padding: 12px">Free Wifi : {{ $room->wifi }}</h4>
                        <h4 style="padding: 12px">Room Type : {{ $room->room_type }}</h4>
                        <h3 style="padding: 12px">Price : {{ $room->price }}</h3>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE (BOOKING FORM) -->
            <div class="col-md-4">

                <h2 class="fw-bold text-center mb-4" style="font-size: 32px;">
    Book Room
</h2>

                <!-- SUCCESS MESSAGE -->
                @if(session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        {{ session()->get('message') }}
                    </div>
                @endif

                <!-- ERROR MESSAGE -->
                @if($errors->any())
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li style="color:red">{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <!-- FORM -->
                <form action="{{ url('add_booking',$room->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ Auth::id() ? Auth::user()->name : '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ Auth::id() ? Auth::user()->email : '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="number" name="phone" class="form-control"
                               value="{{ Auth::id() ? Auth::user()->phone : '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Start Date</label>
                        <input type="date" name="startDate" id="startDate" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>End Date</label>
                        <input type="date" name="endDate" id="endDate" class="form-control" required>
                    </div>

                    <div class="mt-3">
                        <input type="submit" class="btn btn-primary w-100" value="Book Room">
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- Footer -->
@include('home.footer')

<!-- jQuery (REQUIRED for your script) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Date Validation Script -->
<script>
    $(function () {
        let dtToday = new Date();

        let month = dtToday.getMonth() + 1;
        let day = dtToday.getDate();
        let year = dtToday.getFullYear();

        if (month < 10) month = '0' + month;
        if (day < 10) day = '0' + day;

        let minDate = year + '-' + month + '-' + day;

        $('#startDate').attr('min', minDate);
        $('#endDate').attr('min', minDate);

        // Ensure endDate is always after startDate
        $('#startDate').on('change', function () {
            $('#endDate').attr('min', this.value);
        });
    });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>