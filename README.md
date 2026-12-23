<a id="readme-top"></a>

<div align="center">

# Koi Ramen 🍜

A website for a Japanese ramen restaurant, with a menu, table reservations and user accounts.

</div>

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Composer](https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white)

<details>
  <summary>Table of Contents</summary>
  <ol>
    <li><a href="#about">About The Project</a></li>
    <li><a href="#built-with">Built With</a></li>
    <li><a href="#getting-started">Getting Started</a></li>
    <li><a href="#contributors">Contributors</a></li>
    <li><a href="#copyright">Copyright</a></li>
  </ol>
</details>

## About

Koi Ramen is a student project: a website for a ramen restaurant where visitors can browse the menu and reserve a table online.

- Home, menu and about pages
- Sign up and log in
- Table reservations, saved to the database and sent by email
- Contact form that sends an email

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Built With

| Layer | Technology |
| --- | --- |
| Back end | PHP (PDO) |
| Database | MySQL |
| Front end | HTML, CSS, JavaScript |
| Email | PHPMailer with Mailtrap |
| Configuration | vlucas/phpdotenv |
| Dependencies | Composer |

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (Apache, PHP and MySQL)
- [Composer](https://getcomposer.org/)
- A [Mailtrap](https://mailtrap.io/) account, for the email features

### Setup

1. Clone the repository into `xampp/htdocs`.
   ```sh
   git clone https://github.com/EJD222/koi-ramen.git
   ```
2. Install the dependencies.
   ```sh
   composer install
   ```
3. Create a MySQL database named `koi_db`, then create the two tables from [`queries.txt`](queries.txt). Remove the `//` comment lines before running it.
4. Copy `.env.example` to `.env` and check the database settings.
5. Add your own Mailtrap username and password to `.env` as `MAIL_USERNAME` and `MAIL_PASSWORD`.
6. Start Apache and MySQL, then open `http://localhost/koi-ramen`.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Contributors

| Name | Role |
| --- | --- |
| Elmalia Jane S. Diaz ([@EJD222](https://github.com/EJD222)) | Full-Stack Developer |
| Joshua Benneth P. Daguio ([@JoshDaguio](https://github.com/JoshDaguio)) | Full-Stack Developer |
| Lhizel Tabual ([@lhzltbl](https://github.com/lhzltbl)) | Front-End Developer |
| Paulo Bondoc ([@paulowinter](https://github.com/paulowinter)) | Front-End Developer |

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Copyright

Copyright © 2023 Elmalia Jane S. Diaz, Joshua Benneth P. Daguio, Lhizel Tabual and Paulo Bondoc. All rights reserved.

This is a student project and Koi Ramen is not a real business. Fonts, libraries and any third-party images belong to their respective owners.

<p align="right">(<a href="#readme-top">back to top</a>)</p>
