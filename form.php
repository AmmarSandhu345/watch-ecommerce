<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Registration Form</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #1d2b64, #f8cdda);
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      max-width: 500px;
      width: 40%;
     
      
    }

    .panel {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      padding: 30px;
    }

    .panel-heading h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
    }

    .form-control {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .radio-inline {
      margin-right: 15px;
    }

    .btn-primary {
      background: linear-gradient(to right, #007bff, #00c6ff);
      color: white;
      padding: 12px;
      width: 100%;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }

    .error {
      color: red;
      font-size: 13px;
      display: none;
      margin-top: 5px;
    }

    .panel-footer {
      text-align: center;
      margin-top: 20px;
      color: #666;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="panel panel-primary">
      <div class="panel-heading">
        <h1>Registration Form</h1>
      </div>
      <div class="panel-body">
        <form id="registrationForm" action="connect.php" method="post" novalidate>
          <div class="form-group">
            <label for="firstName">First Name</label>
            <input type="text" class="form-control" id="firstName" name="firstName">
            <div class="error" id="firstNameError">Please enter your first name</div>
          </div>

          <div class="form-group">
            <label for="lastName">Last Name</label>
            <input type="text" class="form-control" id="lastName" name="lastName">
            <div class="error" id="lastNameError">Please enter your last name</div>
          </div>

          <div class="form-group">
            <label>Gender</label>
            <label class="radio-inline"><input type="radio" name="gender" value="m"> Male</label>
            <label class="radio-inline"><input type="radio" name="gender" value="f"> Female</label>
            <label class="radio-inline"><input type="radio" name="gender" value="o"> Others</label>
            <div class="error" id="genderError">Please select your gender</div>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="text" class="form-control" id="email" name="email">
            <div class="error" id="emailError">Please enter your email</div>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password">
            <div class="error" id="passwordError">Please enter your password</div>
          </div>

          <div class="form-group">
            <label for="number">Phone Number</label>
            <input type="number" class="form-control" id="number" name="number">
            <div class="error" id="numberError">Please enter your phone number</div>
          </div>

         <button>  <input type="submit" class="btn btn-primary" value="Register"></button>
        <button><input type="reset" class="btn btn-primary" value="reset"></button> 
         
        </form>
      </div>
      <div class="panel-footer">
        <small>&copy; Technical Babaji</small>
      </div>
    </div>
  </div>

  <script>
    document.getElementById("registrationForm").addEventListener("submit", function (e) {
      let valid = true;

      const firstName = document.getElementById("firstName");
      const lastName = document.getElementById("lastName");
      const gender = document.querySelector('input[name="gender"]:checked');
      const email = document.getElementById("email");
      const password = document.getElementById("password");
      const number = document.getElementById("number");

      function checkField(field, errorId) {
        if (!field || field.value.trim() === "") {
          document.getElementById(errorId).style.display = "block";
          valid = false;
        } else {
          document.getElementById(errorId).style.display = "none";
        }
      }

      checkField(firstName, "firstNameError");
      checkField(lastName, "lastNameError");
      checkField(email, "emailError");
      checkField(password, "passwordError");
      checkField(number, "numberError");

      if (!gender) {
        document.getElementById("genderError").style.display = "block";
        valid = false;
      } else {
        document.getElementById("genderError").style.display = "none";
      }

      if (!valid) e.preventDefault(); // Stop form from submitting
    });
  </script>

</body>
</html>
