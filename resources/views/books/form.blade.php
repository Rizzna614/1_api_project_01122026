<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Add Book</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 600px; margin: 2rem auto; padding: 0 1rem; }
    .form-group { margin-bottom: 1rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.5rem; box-sizing: border-box; }
    button { padding: 0.75rem 1.5rem; background: #007BFF; color: white; border: none; cursor: pointer; }
    button:hover { background: #0056b3; }
    #messages { margin-top: 2rem; }
    .message { background: #f0f0f0; padding: 0.5rem; margin-bottom: 0.5rem; border-radius: 4px; }
    .error { color: red; font-size: 0.875rem; margin-top: 0.5rem; }
  </style>
</head>
<body>
  <h1>Add Book</h1>

  <form id="book-form">
    <div class="form-group">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" required>
      <div class="error" id="title-error"></div>
    </div>
    <div class="form-group">
      <label for="author">Author</label>
      <input type="text" id="author" name="author" required>
      <div class="error" id="author-error"></div>
    </div>
    <div class="form-group">
      <label for="released">Released at</label>
      <input type="date" id="released" name="released" required>
      <div class="error" id="released-error"></div>
    </div>
    <button type="submit">Submit</button>
  </form>

  <div id="messages"></div>

  <script>
    document.getElementById('book-form').addEventListener('submit', function(event) {
      event.preventDefault();

      const title = document.getElementById('title').value.trim();
      const author = document.getElementById('author').value.trim();
      const released = document.getElementById('released').value.trim();

      // Simple client-side validation
      let valid = true;

      if (!title) {
        document.getElementById('title-error').textContent = 'Title is required';
        valid = false;
      } else {
        document.getElementById('title-error').textContent = '';
      }

      if (!author) {
        document.getElementById('author-error').textContent = 'Author is required';
        valid = false;
      } else {
        document.getElementById('author-error').textContent = '';
      }

      if (!released) {
        document.getElementById('released-error').textContent = 'Released at is required';
        valid = false;
      } else {
        document.getElementById('released-error').textContent = '';
      }

      if (!valid) return;

      // Send data to Laravel via fetch
      fetch('/books', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ title, author, released })
      })
      .then(response => response.json())
      .then(data => {
        // Display success message
        const msgDiv = document.createElement('div');
        msgDiv.className = 'message';
        msgDiv.innerHTML = `<strong>Title:</strong> ${data.title}<br><strong>Author:</strong> ${data.author}<br><strong>Released at:</strong> ${data.released}`;
        document.getElementById('messages').appendChild(msgDiv);

        // Reset form
        document.getElementById('book-form').reset();
      })
      .catch(error => {
        console.error('Error:', error);
        alert('There was an error submitting the form.');
      });
    });
  </script>
</body>
</html>