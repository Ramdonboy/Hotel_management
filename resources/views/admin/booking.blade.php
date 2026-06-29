<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style type="text/css">
            .table_deg{
                border: 2px solid black;
                width: 100%;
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
            img{
    width: 100%;
    height: 80px;
    object-fit: cover;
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
                    <th class="th_deg">Room_id</th>
                    <th class="th_deg">Name</th>
                    <th class="th_deg">Email</th>
                    <th class="th_deg">Phone</th>
                    <th class="th_deg">Arrivel Date</th>
                    <th class="th_deg">Leaving Date</th>
                    <th class="th_deg">Status</th>
                    <th class="th_deg">Room Title</th>
                    <th class="th_deg">price</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Delete</th>
                    <th class="th_deg">status Update</th>
                </tr>
                @foreach($data as $data )
                
                
                <tr>
                    <td>{{ $data->room_id }}</td>
                    <td>{{ $data->name }}</td>
                    <td>{{ $data->email }}</td>
                    <td>{{ $data->phone }}</td>
                    <td>{{ $data->start_date }}</td>
                   <td>{{ $data->end_date}}</td>
                   <td>
                     @if($data->status == 'Approve')
                     <span style="color: green">Approved</span>
                     @endif
                      @if($data->status == 'Rejected')
                     <span style="color: red">Rejected</span>
                     @endif
                      @if($data->status == 'waiting')
                     <span style="color: yellow">Waiting</span>
                     @endif

                   </td>
                   <td>{{ $data->room->room_title }}</td>
                   <td>{{ $data->room->price }}</td>
                   <td>
                    <img src="/room/{{ $data->room->image }}">
                   </td>
                   <td>
                    <a onclick="return confirm('Are you sure to delete this')"; class="btn btn-danger" href="{{ url('delete_booking',$data->id) }}">Delete</a>
                   </td>
                <td>
                   <span style="padding-bottom: 10px"> <a class="btn btn-success" href="{{ url('approve_book',$data->id) }}">Approve</a>
                   </span>
                    <a class="btn btn-warning" href="{{ url('reject_book',$data->id) }}">Rejected</a>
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