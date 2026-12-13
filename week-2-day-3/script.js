
// =====================================
// 1. TEN ARROW FUNCTIONS
// =====================================

// 1. Add two numbers
const add = (a, b) => a + b;

// 2. Subtract two numbers
const subtract = (a, b) => a - b;

// 3. Multiply two numbers
const multiply = (a, b) => a * b;

// 4. Divide two numbers
const divide = (a, b) =>
    b !== 0 ? a / b : "Cannot divide by zero";

// 5. Greet with default parameter
const greet = (name = "Guest") => `Hello, ${name}!`;

// 6. Square a number
const square = number => number * number;

// 7. Calculate total using rest operator
const calculateTotal = (...numbers) =>
    numbers.reduce((total, number) => total + number, 0);

// 8. Find the largest number using rest and spread
const findLargest = (...numbers) => Math.max(...numbers);

// 9. Combine arrays using spread
const combineArrays = (arr1, arr2) => [...arr1, ...arr2];

// 10. Display user details using destructuring
const displayUser = ({ name, age }) =>
    `Name: ${name}, Age: ${age}`;


// =====================================
// 2. TEST TEN FUNCTIONS
// =====================================

console.log("----- Function Results -----");

console.log(add(10, 5));
console.log(subtract(10, 5));
console.log(multiply(10, 5));
console.log(divide(10, 5));
console.log(greet());
console.log(square(4));
console.log(calculateTotal(10, 20, 30));
console.log(findLargest(10, 50, 30));
console.log(combineArrays([1, 2], [3, 4]));
console.log(displayUser({ name: "Yuvasri", age: 18 }));


// =====================================
// 3. PROMISE USING THEN AND CATCH
// =====================================

const getMessage = () => {
    return new Promise((resolve, reject) => {
        const success = true;

        setTimeout(() => {
            if (success) {
                resolve("Promise executed successfully!");
            } else {
                reject("Something went wrong!");
            }
        }, 1000);
    });
};

getMessage()
    .then(message => {
        console.log(message);
    })
    .catch(error => {
        console.error("Promise Error:", error);
    });


// =====================================
// 4. ASYNC / AWAIT
// =====================================

const showMessage = async () => {
    try {
        const message = await getMessage();
        console.log("Async/Await:", message);
    } catch (error) {
        console.error("Async Error:", error);
    }
};

showMessage();


// =====================================
// 5. FETCH API USING JSONPLACEHOLDER
// =====================================

const loadUsers = async () => {
    const userList = document.getElementById("userList");
    const output = document.getElementById("output");

    userList.innerHTML = "Loading users...";
    output.textContent = "Fetching data from API...";

    try {
        const response = await fetch(
            "https://jsonplaceholder.typicode.com/users"
        );

        if (!response.ok) {
            throw new Error("Failed to fetch users");
        }

        const users = await response.json();

        userList.innerHTML = "";

        users.forEach(user => {
            const userCard = document.createElement("div");

            userCard.className = "user-card";

            userCard.innerHTML = `
                <h3>${user.name}</h3>
                <p>Email: ${user.email}</p>
                <p>City: ${user.address.city}</p>
                <p>Company: ${user.company.name}</p>
            `;

            userList.appendChild(userCard);
        });

        output.textContent = `${users.length} users loaded successfully!`;

    } catch (error) {
        userList.textContent = "Unable to load users. Please try again.";
        output.textContent = `Error: ${error.message}`;
        console.error("Fetch Error:", error);
    }
};


// =====================================
// 6. BUTTON EVENT LISTENER
// =====================================

document.getElementById("loadUsers").addEventListener("click", loadUsers);

