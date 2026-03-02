<!DOCTYPE html>
<html>
<head>
    <title> Student Form</title>

    <style>
        .pass {
            color: green;
            font-weight: bold;
        }
        .fail {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2>Student Information</h2>

   <form id="studentForm">
        <label>
            Student Name:
            <input type="text" id="name" required>
        </label>
        <br><br>

        <label>
            Student ID:
            <input type="text" id="id" required>
        </label>
        <br><br>

        <label>
            Email:
            <input type="email" id="email" required>
        </label>
        <br><br>

        <label>
            Department:
            <select id="department" required>
                <option value="">Select</option>
                <option value="Computer Science">Computer Science</option>
                <option value="IT">IT</option>
                <option value="Engineering">Engineering</option>
            </select>
        </label>
        <br><br>

        <label>
            Marks:
            <input type="number" id="marks" required>
        </label>
        <br><br>


        <button type="submit">Submit</button>
        <button type="reset">Clear Form</button> 
    </form>

    <hr>

    <div id="result"></div>

</body>
</html>

<script>

    function Student(name, id, email, department, marks) {
        this.student_name = name;
        this.student_id = id;
        this.email = email;
        this.department = department;
        this.marks = marks;
        this.status = marks >= 50 ? true : false;

        this.display = function () {
            let result = document.getElementById("result");
            result.innerHTML =
                "<p><b>Name:</b> " + this.student_name + "</p>" +
                "<p><b>ID:</b> " + this.student_id + "</p>" +
                "<p><b>Email:</b> " + this.email + "</p>" +
                "<p><b>Department:</b> " + this.department + "</p>" +
                "<p><b>Marks:</b> " + this.marks + "</p>" +
                "<p class='" + (this.status ? "pass" : "fail") + "'>" +
                "<b>Status:</b> " + this.grade() +
                "</p>";
        };
    }

    Student.prototype.grade = function () {
        return this.status ? "Pass" : "Fail";
    };


    document.getElementById("studentForm").addEventListener("submit", function(event) {
        event.preventDefault(); 

        let name = document.getElementById("name").value;
        let id = document.getElementById("id").value;
        let email = document.getElementById("email").value;
        let department = document.getElementById("department").value;
        let marks = Number(document.getElementById("marks").value);

        const student = new Student(name, id, email, department, marks);
        student.display();
        this.reset(); 
    });
</script>
