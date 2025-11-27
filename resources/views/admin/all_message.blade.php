<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style type="text/css">

    

     .table_deg {
          border: 2px solid white;
          margin: auto;
          width: 70%;
          text-align: center;
          margin-top: 40px;
          border-collapse: collapse;
          color: white;
      }
      .th_deg {
          background-color: skyblue;
          color: black;
          padding: 10px;
      }
      td {
          border: 1px solid white;
          padding: 8px;
      }
      </style>
  </head>
  <body>
    @include('admin.header')
    @include('admin.sidebar')
   


      <!-- Sidebar Navigation end-->
     <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

<table class="table_deg">
            <tr>
              <th class="th_deg">Name</th>
              <th class="th_deg">Email</th>
              <th class="th_deg">Phone</th>
              <th class="th_deg">Message</th>
                   <th class="th_deg">Send Email</th>
              
            </tr>
         @foreach($messages as $message)
<tr>
    <td>{{ $message->name }}</td>
    <td>{{ $message->email }}</td>
    <td>{{ $message->phone }}</td>
    <td>{{ $message->message }}</td>
    <td>
        <a class="btn btn-success" href="{{url('send_mail',$message->id)}}">send mail</a>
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