document.addEventListener("DOMContentLoaded", function () {
  fetch("php/check_session.php")
    .then(response => response.json())
    .then(data => {
      const loginLink = document.querySelector('a[href="login.html"], a[href="login.php"]');
      const loginSection = document.querySelector('.login-section');
      // console.log("Auth check:", data, "Login Link found:", !!loginLink, "Login Section found:", !!loginSection);

      if (data.logged_in) {
        // UPDATE NAV LINK
        if (loginLink) {
          loginLink.textContent = "Logout";
          loginLink.href = "login.php"; // Redirect to login.php where Profile/Logout buttons are
        }

        // HANDLE LOGIN PAGE CONTENT
        // If we are on the login page (detected by presence of .login-section)
        if (loginSection) {
          // Replace the login form with a logout confirmation
          loginSection.innerHTML = `
                        <div class="container">
                            <div class="login-box" style="text-align: center;">
                                <h2>Welcome back, ${data.first_name}!</h2>
                                <p>You are already logged in.</p>
                                <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 25px;">
                                    <a href="profile.php" class="btn btn-primary" style="width: 100%;">Profile</a>
                                    <button id="page-logout-btn" class="btn btn-danger" style="width: 100%;">Logout</button>
                                </div>
                                <div class="register-link" style="margin-top: 20px;">
                                    <p>Go to <a href="index.php">Home</a> or <a href="menu.php">Menu</a></p>
                                </div>
                            </div>
                        </div>
                    `;
          // Attach event to the button in the page content too
          document.getElementById('page-logout-btn').addEventListener('click', () => {
            showLogoutModal(data.first_name);
          });
        }
      } else {
        // NOT LOGGED IN
        if (loginLink) {
          loginLink.textContent = "Login";
          loginLink.href = "login.php";
        }
      }
    })
    .catch(error => console.error("Error checking session:", error));

  // FUNCTION TO CREATE AND SHOW MODAL
  window.showLogoutModal = function (firstName) {
    // Check if modal already exists
    let modal = document.getElementById('logout-modal');

    if (!modal) {
      // Create Modal HTML
      const modalHTML = `
                <div class="modal-overlay active" id="logout-modal" style="z-index: 9999;">
                    <div class="modal-container" style="max-width: 400px; text-align: center;">
                        <div class="modal-header" style="justify-content: center;">
                            <h3>Logout Confirmation</h3>
                        </div>
                        <div class="modal-body">
                            <p style="font-size: 1.1rem; margin: 20px 0;">Are you sure you want to Log out, <strong>${firstName}</strong>?</p>
                        </div>
                        <div class="modal-footer" style="justify-content: center; gap: 15px;">
                            <button class="btn btn-outline-danger" id="cancel-logout">No</button>
                            <button class="btn btn-danger" id="confirm-logout">Yes</button>
                        </div>
                    </div>
                </div>
            `;

      // Append to body
      document.body.insertAdjacentHTML('beforeend', modalHTML);
      modal = document.getElementById('logout-modal');

      // Add Event Listeners for the new modal elements
      document.getElementById('cancel-logout').addEventListener('click', () => {
        modal.remove(); // Remove modal from DOM on cancel
      });

      document.getElementById('confirm-logout').addEventListener('click', () => {
        window.location.href = 'php/logout.php';
      });
    }
  }

  // DATABASE CONFIGURATION MODAL LOGIC
  const logoElements = document.querySelectorAll('.logo');
  
  logoElements.forEach(logo => {
    logo.addEventListener('click', function(e) {
      e.preventDefault(); // Prevent navigating to index.php
      showDbConfigModal();
    });
  });

  function showDbConfigModal() {
    let modal = document.getElementById('db-config-modal');

    if (!modal) {
      const modalHTML = `
        <div class="modal-overlay active" id="db-config-modal" style="z-index: 10000; display: flex; align-items: center; justify-content: center; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
            <div class="modal-container" style="background: white; padding: 20px; border-radius: 8px; width: 90%; max-width: 450px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">
                    <h3 style="margin: 0;">Database Configuration</h3>
                    <button id="close-db-config" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
                </div>
                <div class="modal-body">
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Localhost (Host)</label>
                        <input type="text" id="db-host" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" placeholder="localhost">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Port</label>
                        <input type="number" id="db-port" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" placeholder="3306">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Database Name</label>
                        <input type="text" id="db-name" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" placeholder="rileys_db">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">User</label>
                        <input type="text" id="db-user" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" placeholder="root">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Password</label>
                        <input type="password" id="db-pass" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    <div id="db-config-message" style="margin-bottom: 15px; font-size: 0.9rem; font-weight: bold; text-align: center;"></div>
                </div>
                <div class="modal-footer" style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #eee; padding-top: 15px;">
                    <button class="btn btn-outline" id="test-db-connection" style="padding: 8px 15px; border: 1px solid #ccc; background: #f9f9f9; color: #333; cursor: pointer; border-radius: 4px;">Test Connection</button>
                    <button class="btn btn-primary" id="save-db-connection" style="padding: 8px 15px; background: #007bff; color: white; border: none; cursor: pointer; border-radius: 4px;">Save Connection</button>
                </div>
            </div>
        </div>
      `;

      document.body.insertAdjacentHTML('beforeend', modalHTML);
      modal = document.getElementById('db-config-modal');

      document.getElementById('close-db-config').addEventListener('click', () => {
        modal.remove();
      });
      
      // Close modal when clicking outside the container
      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.remove();
        }
      });

      document.getElementById('test-db-connection').addEventListener('click', testDbConnection);
      document.getElementById('save-db-connection').addEventListener('click', saveDbConnection);
    }

    // Fetch current settings to pre-fill
    fetch('php/get_db_config.php')
      .then(res => res.json())
      .then(data => {
        document.getElementById('db-host').value = data.host || 'localhost';
        document.getElementById('db-port').value = data.port || 3306;
        document.getElementById('db-name').value = data.dbname || 'rileys_db';
        document.getElementById('db-user').value = data.user || 'root';
        document.getElementById('db-pass').value = data.password || '';
        document.getElementById('db-config-message').innerText = '';
      })
      .catch(err => console.error('Error fetching DB config:', err));
  }

  function getDbConfigValues() {
    return {
      host: document.getElementById('db-host').value,
      port: document.getElementById('db-port').value,
      dbname: document.getElementById('db-name').value,
      user: document.getElementById('db-user').value,
      password: document.getElementById('db-pass').value
    };
  }

  function testDbConnection() {
    const msgEl = document.getElementById('db-config-message');
    msgEl.innerText = 'Testing...';
    msgEl.style.color = '#555';
    
    fetch('php/test_db_connection.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(getDbConfigValues())
    })
    .then(res => res.json())
    .then(data => {
      msgEl.innerText = data.message;
      msgEl.style.color = data.success ? 'green' : 'red';
    })
    .catch(err => {
      msgEl.innerText = 'Error occurred during test.';
      msgEl.style.color = 'red';
    });
  }

  function saveDbConnection() {
    const msgEl = document.getElementById('db-config-message');
    msgEl.innerText = 'Saving...';
    msgEl.style.color = '#555';

    fetch('php/save_db_config.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(getDbConfigValues())
    })
    .then(res => res.json())
    .then(data => {
      msgEl.innerText = data.message;
      msgEl.style.color = data.success ? 'green' : 'red';
      if (data.success) {
        setTimeout(() => {
          const m = document.getElementById('db-config-modal');
          if (m) m.remove();
        }, 1500);
      }
    })
    .catch(err => {
      msgEl.innerText = 'Error occurred while saving.';
      msgEl.style.color = 'red';
    });
  }
});
