document.getElementById("form1").addEventListener("submit", submitFun1);

var studentDataArr = [];

// Load students from Local Storage when the page loads
loadStudentsFromLocalStorage();

function submitFun1(e) {
    e.preventDefault();

    const form = document.getElementById("form1");
    if (!form.checkValidity()) {
        // If form is not valid, trigger browser's native validation messages
        form.reportValidity();
        return; // Stop the function if validation fails
    }

    var name = document.querySelector("#name").value;
    var number = document.querySelector("#number").value;
    var city = document.querySelector("#city").value;
    var rollNo = document.querySelector("#rollNo").value;

    // Check for duplicate Roll No. before adding
    if (studentDataArr.some(student => student.rollNo === rollNo)) {
        alert("Error: Student with Roll No. " + rollNo + " already exists!");
        return;
    }

    var studentObj = {
        name: name,
        number: number,
        city: city,
        rollNo: rollNo,
        attendanceStatus: null // Initialize attendance status
    };

    studentDataArr.push(studentObj);
    saveStudentsToLocalStorage(); // Save to local storage
    displayFun(studentDataArr); // Re-render the table

    document.querySelector("#form1").reset();
    alert("Student data added successfully!");
}

function displayFun(data) {
    const tbody = document.querySelector("#tbody");
    tbody.innerHTML = ""; // Clear existing rows

    if (data && data.length > 0) {
        data.forEach(function (item, index) {
            var tr = document.createElement("tr");

            var td1 = document.createElement("td");
            td1.innerHTML = index + 1; // Auto-incrementing #
            
            var td2 = document.createElement("td");
            td2.innerHTML = item.name;
            
            var td3 = document.createElement("td");
            td3.innerHTML = item.number;
            
            var td4 = document.createElement("td");
            td4.innerHTML = item.city;
            
            var td5 = document.createElement("td");
            td5.innerHTML = item.rollNo;
            
            var td6 = document.createElement("td");
            td6.classList.add("td6");

            // Attendance Status Display
            if (item.attendanceStatus) {
                // If attendance status exists, display it and an undo button
                const statusButton = document.createElement("button");
                statusButton.textContent = item.attendanceStatus;
                statusButton.classList.add(item.attendanceStatus.toLowerCase() === 'present' ? 'present-btn' : 'absent-btn');
                statusButton.disabled = true; // Disable after selection

                const undoButton = document.createElement("button");
                undoButton.innerHTML = '<i class="fa-solid fa-pencil"></i>'; // Pencil icon for "undo"
                undoButton.classList.add("edit-btn");
                undoButton.title = "Undo Attendance";
                undoButton.addEventListener("click", function () {
                    clearAttendance(index);
                });

                td6.append(statusButton, undoButton);
            } else {
                // Otherwise, display P and A buttons
                var btnP = document.createElement("button");
                btnP.innerHTML = "P";
                btnP.classList.add("present-btn"); // Default styling
                btnP.addEventListener("click", function () {
                    updateAttendance(index, "Present");
                });

                var btnA = document.createElement("button");
                btnA.innerHTML = "A";
                btnA.classList.add("absent-btn"); // Default styling
                btnA.addEventListener("click", function () {
                    updateAttendance(index, "Absent");
                });
                td6.append(btnP, btnA);
            }

            // Actions column for Delete button
            var td7 = document.createElement("td");
            const deleteButton = document.createElement("button");
            deleteButton.innerHTML = '<i class="fa-solid fa-trash"></i>'; // Trash icon
            deleteButton.classList.add("delete-btn"); // Add a class for styling
            deleteButton.title = "Delete Student";
            deleteButton.addEventListener("click", function() {
                // Confirm deletion to prevent accidental removal
                if (confirm(`Are you sure you want to delete student ${item.name} (Roll No: ${item.rollNo})?`)) {
                    deleteStudent(index);
                }
            });
            td7.appendChild(deleteButton);
            
            tr.append(td1, td2, td3, td4, td5, td6, td7); // Append all cells including the new Actions cell
            tbody.append(tr);
        });
    } else {
        const noDataRow = document.createElement("tr");
        // Adjusted colspan to 7 for the new 'Actions' column
        noDataRow.innerHTML = "<td colspan='7' style='text-align:center; padding: 20px; color: #6b7280;'>No students added yet.</td>";
        tbody.appendChild(noDataRow);
    }
}

function clearAttendance(index) {
    studentDataArr[index].attendanceStatus = null;
    saveStudentsToLocalStorage();
    displayFun(studentDataArr); // Re-render to show P/A buttons
}

function deleteStudent(index) {
    studentDataArr.splice(index, 1); // Remove 1 element at the specified index
    saveStudentsToLocalStorage();
    displayFun(studentDataArr); // Re-render the table
}

function updateAttendance(index, status) {
    studentDataArr[index].attendanceStatus = status;
    saveStudentsToLocalStorage();
    displayFun(studentDataArr); // Re-render to show updated status
}

function saveStudentsToLocalStorage() {
    localStorage.setItem('students', JSON.stringify(studentDataArr));
}

function loadStudentsFromLocalStorage() {
    const storedStudents = localStorage.getItem('students');
    if (storedStudents) {
        studentDataArr = JSON.parse(storedStudents);
    }
    displayFun(studentDataArr);
}