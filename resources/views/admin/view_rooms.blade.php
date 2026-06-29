<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
        <style type="text/css">
            .table_deg{
                border: 2px solid black;
                width: 80%;
                margin: auto;
                text-align: center;
                margin-top: 40px;
            }
            .th_deg{
                background-color: skyblue;
                padding: 10px;
            }
            tr{
                border: 3px solid black;
            }
            td{
                padding: 10px;
            }
          
            </style>
  </head>
  <body>
    <header class="header">   
     @include('admin.header')
    </header>
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
           <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <table class="table_deg">
                <tr>
                    <th class="th_deg">Room title</th>
                    <th class="th_deg">Description</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">Wifi</th>
                    <th class="th_deg">Room type</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Delete</th>
                    <th class="th_deg">Update</th>
                </tr>
                @foreach($data as $room)
                <tr>
                    <td>{{ $room->room_title }}</td>
                    <td>{!! \Illuminate\Support\Str::limit($room->description,150) !!}</td>
                    <td>{{ $room->price }}$</td>
                    <td>{{ $room->wifi }}</td>
                    <td>{{ $room->room_type }}</td>
                    <td>
                        <img width="100" src="{{ asset('room/'.$room->image) }}">

                </td>
                <td>
                <a onclick="return confirm('Are you sure to delete this?')" 
                class="btn btn-danger" 
                href="{{ url('room_delete',$room->id) }}">
                Delete
                </a>
                </td>
                <td>
                    <a  
                    class="btn btn-warning" href="{{ url('room_update',$room->id) }}">Update</a>
                </td>
                </tr>
                @endforeach
                </table>
            </div>
            </div>
            </div>
       @include('admin.footer')
  </body>
</html>