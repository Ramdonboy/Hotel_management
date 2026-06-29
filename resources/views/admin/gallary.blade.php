<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    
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
         <center>
           <h1 style="font-size: 40px; font-weight: bolder; color: white; ">Gallary</h1>
           <div class="row">
           @foreach ($gallary as $gallary )
           <div class="col-md-4">
           <img style="height: 300px!important; width: 300px!important;" src="/gallary/{{ $gallary->image }}">
           <a class="btn btn-danger" href="{{ url('delete_gallary',$gallary->id) }}">Delete Image</a>
           </div>
           @endforeach
          </div>


            <form  action="{{ url('upload_gallary') }}" method="post" enctype="multipart/form-data">
                @csrf
               <div style="padding: 30px;">
                <label style="color:white">Upload Image</label>
                <input type="file" name="image" required>
               
                <input class="btn btn-primary" type="submit" value="Add Image">
               </div>


            </form>
            </center>
            </div>
            </div>
          </div>
       @include('admin.footer')
  </body>
</html>