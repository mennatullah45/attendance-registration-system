
        @extends('mainlayout')
        @section('content')
        <h1>Attendance Form</h1>
        <form method="POST" action="/attendantSubmit">
            @csrf 
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>
            
            <div class="form-group">
                <label for="job_title">Job Title</label>
                <input type="text" id="job_title" name="job" placeholder="Enter your job title" required>
            </div>
            
            <button type="submit">Submit</button>
        </form>
    </div>
    @endsection

