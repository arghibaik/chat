<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Anonymous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .chat-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }
        .chat-bubble {
            background: #ffffff;
            border-radius: 15px;
            padding: 10px 15px;
            margin: 10px auto;
            max-width: 70%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .chat-input {
            border-top: 1px solid #ddd;
            padding: 10px;
            background: white;
        }
        /* Sidebar menu */
        .sidebar {
            position: fixed;
            top: 0; left: -250px;
            width: 250px;
            height: 100%;
            background: #343a40;
            color: white;
            transition: left 0.3s;
            padding: 20px;
        }
        .sidebar.active { left: 0; }
        .sidebar h5 { cursor: pointer; margin-bottom: 10px; }
        .sidebar .submenu { margin-left: 15px; display: none; }
        .sidebar .submenu a {
            display: block;
            color: #ccc;
            text-decoration: none;
            margin: 5px 0;
        }
        /* Biar konten bisa bergeser kalau sidebar aktif */
        body.sidebar-open .chat-container,
        body.sidebar-open .chat-input,
        body.sidebar-open nav.navbar {
            margin-left: 250px;
            transition: margin-left 0.3s;
        }
        /* Responsive untuk HP */
        @media (max-width: 576px) {
            .chat-bubble {
                max-width: 90%; /* biar bubble nggak terlalu mepet */
                font-size: 14px; /* teks lebih kecil */
            }

            .sidebar {
                width: 200px; /* sidebar lebih kecil di hp */
            }

            .chat-input input {
            font-size: 14px; 
            }

            .chat-input button {
                font-size: 14px;
                padding: 6px 12px; /* tombol lebih nyaman ditekan */
            }

            .navbar-brand {
            font-size: 16px; 
            }
        }

    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-light bg-light">
        <button class="btn btn-outline-secondary" id="menuToggle">☰</button>
        <span class="navbar-brand mx-auto text-truncate">Tinggalkan Jejak 🗿</span>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h5 id="arghiToggle">Arghi ▾</h5>
        <div class="submenu" id="arghiMenu">
            <a href="#" data-bs-toggle="modal" data-bs-target="#feedbackModal">Kirim masukan ke Arghi</a>
        </div>
    </div>

    <!-- Chat content -->
    <div class="chat-container">
        @foreach($messages as $msg)
            <div class="chat-bubble {{ $msg->type == 'feedback' ? 'bg-warning' : '' }}">
                <strong>{{ $msg->username ?? 'Anonim' }}</strong><br>
                {{ $msg->content }}
            </div>
        @endforeach
    </div>

    <!-- Input -->
    <form action="{{ route('chat.send') }}" method="POST" class="chat-input d-flex">
        @csrf
        <input type="text" name="content" class="form-control me-2" placeholder="Ketik pesan anonymous..." required>
        <button type="submit" class="btn btn-primary">Kirim</button>
    </form>

    <!-- Modal Feedback -->
    <div class="modal fade" id="feedbackModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('chat.feedback') }}" method="POST" class="modal-content shadow-lg border-0 rounded-4">
                @csrf
                <div class="modal-header border-0" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                    <h5 class="modal-title text-white">
                    🚀 Kirim Masukan ke Arghi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-semibold">Masukan Anda</label>
                    <textarea 
                        name="content" 
                        class="form-control rounded-3 border-1 shadow-sm" 
                        rows="4" 
                        placeholder="Tulis masukan dengan santai..." 
                        required
                    ></textarea>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn w-100 py-2 fw-semibold text-white rounded-3" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border: none;">
                     Kirim Masukan
                    </button>
                </div>
            </form>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle
        document.getElementById('menuToggle').onclick = () => {
            document.getElementById('sidebar').classList.toggle('active');
            document.body.classList.toggle('sidebar-open');
        };


        // Toggle Arghi submenu
        document.getElementById('arghiToggle').onclick = () => {
            let menu = document.getElementById('arghiMenu');
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
        };
    </script>
</body>
</html>
