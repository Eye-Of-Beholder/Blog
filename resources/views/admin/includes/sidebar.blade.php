<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <div class="sidebar">

        <ul class="pt-3 nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">


            <li class="nav-item">
                <a href="{{ route('admin.main.index') }}" class="nav-link">
                    <i class="nav-icon fa-solid fa-house"></i>
                    <p>Главная</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.user.index') }}" class="nav-link">
                    <i class="nav-icon fa-solid fa-users"></i>
                    <p>Пользователи</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.post.index') }}" class="nav-link">
                    <i class="nav-icon fas fa-file-lines"></i>
                    <p>Посты</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.category.index') }}" class="nav-link">
                    <i class="nav-icon fas fa-solid fa-tag"></i>
                    <p>Категории</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.news.index') }}" class="nav-link">
                    <i class="nav-icon fas fa-solid fa-newspaper"></i>
                    <p>Новости</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.tag.index') }}" class="nav-link">
                    <i class="nav-icon fas fa-solid fa-tag"></i>
                    <p>Тэги</p>
                </a>
            </li>
        </ul>
    </div>

</aside>
