// Function to handle form submissions
function handleFormSubmit(event, url, callback) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const formProps = Object.fromEntries(formData);

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formProps),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            callback(data);
        } else {
            alert(data.message || 'An error occurred');
        }
    })
    .catch(error => console.error('Error:', error));
}

// Function to handle login
function handleLogin(event) {
    handleFormSubmit(event, 'login.php', (data) => {
        window.location.href = 'vote.html';
    });
}

// Function to handle registration
function handleRegister(event) {
    handleFormSubmit(event, 'register.php', (data) => {
        alert('Registration successful');
        window.location.href = 'login.html';
    });
}

// Function to handle voting
function handleVote(event) {
    handleFormSubmit(event, 'vote.php', (data) => {
        alert('Vote submitted successfully');
        window.location.href = 'results.html';
    });
}

// Function to load candidates for voting dynamically
function loadCandidates() {
    fetch('candidates.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const voteForm = document.getElementById('voteForm');
            data.candidates.forEach(candidate => {
                const option = document.createElement('div');
                option.className = 'vote-option';
                option.innerHTML = `
                    <input type="radio" id="candidate-${candidate.id}" name="candidate" value="${candidate.id}" required>
                    <label for="candidate-${candidate.id}">${candidate.name}</label>
                `;
                voteForm.insertBefore(option, voteForm.querySelector('button'));
            });
        } else {
            alert(data.message || 'Failed to load candidates');
        }
    })
    .catch(error => console.error('Error:', error));
}

// Function to load results dynamically
function loadResults() {
    fetch('results.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const resultsContainer = document.getElementById('resultsContainer');
            resultsContainer.innerHTML = '';
            data.results.forEach(result => {
                const resultElement = document.createElement('div');
                resultElement.className = 'result';
                resultElement.innerHTML = `
                    <span>${result.candidate}</span>
                    <span>${result.votes} votes</span>
                `;
                resultsContainer.appendChild(resultElement);
            });
        } else {
            alert(data.message || 'Failed to load results');
        }
    })
    .catch(error => console.error('Error:', error));
}

// Attach event listeners to forms
document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const voteForm = document.getElementById('voteForm');
    const resultsPage = document.getElementById('resultsContainer');

    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }

    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }

    if (voteForm) {
        voteForm.addEventListener('submit', handleVote);
        loadCandidates(); // Load candidates when the vote page is accessed
    }

    if (resultsPage) {
        loadResults(); // Load results when the results page is accessed
    }
});