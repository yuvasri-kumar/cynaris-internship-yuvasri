
// Student dataset
const students = [
    { id: 1, name: "Arun", marks: 85, course: "HTML" },
    { id: 2, name: "Priya", marks: 92, course: "CSS" },
    { id: 3, name: "Kumar", marks: 75, course: "JavaScript" },
    { id: 4, name: "Divya", marks: 88, course: "React" }
];

// Arrow function
const displayStudents = (data) => {
    const studentList = document.getElementById("studentList");

    studentList.innerHTML = data.map(({ name, marks, course }) =>
        `<li>${name} - ${marks} marks - ${course}</li>`
    ).join("");
};

// Array map()
const studentNames = students.map(student => student.name);

console.log("Student Names:", studentNames);

// Array filter()
const passedStudents = students.filter(student => student.marks >= 80);

console.log("Passed Students:", passedStudents);

// Array reduce()
const totalMarks = students.reduce((total, student) =>
    total + student.marks, 0
);

console.log("Total Marks:", totalMarks);

// Array destructuring
const [firstStudent, secondStudent] = students;

console.log("First Student:", firstStudent.name);
console.log("Second Student:", secondStudent.name);

// Object destructuring
const { name, course } = firstStudent;

console.log("Name:", name);
console.log("Course:", course);

// Template literals
document.getElementById("totalStudents").textContent =
    `Total Students: ${students.length}`;

document.getElementById("totalMarks").textContent =
    `Total Marks: ${totalMarks}`;

// Display all students
displayStudents(students);

// Event listener for search
document.getElementById("searchInput").addEventListener("input", (event) => {
    const searchValue = event.target.value.toLowerCase();

    const filteredStudents = students.filter(student =>
        student.name.toLowerCase().includes(searchValue)
    );

    displayStudents(filteredStudents);
});

// Event listener for show all button
document.getElementById("showAll").addEventListener("click", () => {
    displayStudents(students);
});
