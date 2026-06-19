<aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav h-100 d-flex flex-column" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link collapsed " href="/">
        <i class="bi bi-house"></i>
        <span>Home</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="/products">
        <i class="bi bi-archive"></i>
        <span>Produk</span>
      </a>
    </li>

    <?php if (session()->get("auth")["role"] !== "admin"): ?>
    <li class="nav-item">
      <a class="nav-link collapsed" href="/keranjang">
        <i class="bi bi-cart"></i>
        <span>Keranjang</span>
      </a>
    </li>
    <?php endif; ?>

    <li class="nav-item mt-auto">
        <a href="/auth/logout" class="nav-link collapsed justify-content-center">
            Logout
        </a>
    </li>

  </ul>

</aside><!-- End Sidebar-->
