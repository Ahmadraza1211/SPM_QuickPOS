# SPM_QuickPOS
Quick 8 Contain different Feature of QuickPOS.
# QuickPOS Landing Page

Jira project:
https://ahmadraza2607.atlassian.net/jira/software/projects/QUIC/boards/69/backlog?atlOrigin=eyJpIjoiNzQ0NmM4N2FmZDc4NDE0Y2JiYjJmNWFjN2RkNzg3ZGMiLCJwIjoiaiJ9

## Project Purpose

QuickPOS is a fictional Point of Sale (POS) software product. This repository contains its responsive marketing landing page, built as the CS4002 semester project. The goal is to practice Agile project management with Jira (Scrum, two one-week sprints), a reviewed GitHub workflow (feature branches, pull requests and code review), and basic continuous integration with GitHub Actions.

The deliverable is a landing page, not a full POS application.

## Features

- Responsive navigation header with a mobile hamburger menu and a Sign Up call to action
- Hero section with a headline, a Get Started button and a CSS-only POS dashboard mockup
- Features section with four feature cards (Inventory, Analytics, Customers, Integration)
- Pricing section with Basic, Pro and Enterprise plans
- Contact form with server-side PHP validation and a thank-you page
- Footer with product links and social placeholders

## Technologies

- PHP 8.4 (plain PHP, no framework, no database)
- HTML5, CSS3 and vanilla JavaScript
- Jira (Scrum project) for planning and tracking
- GitHub for version control and pull requests
- GitHub Actions for continuous integration

## Run Locally

Requirements: PHP 8.2 or newer available in your PATH. Check with:


php -v


Clone the repository and start the built-in PHP server from the project root:


git clone https://github.com/Ahmadraza1211/SPM_QuickPOS.git
cd SPM_QuickPOS
php -S localhost:8000 -t public


Then open http://localhost:8000 in your browser. No database, email service or authentication is needed.

## Contact Form

The form posts to public/contact.php. The validation logic lives in src/validation.php as a function, validate_contact(), so it can be tested without a browser.

Rules: the name is required and at most 100 characters, the email is required and must be a valid address, and the message is required and must be between 10 and 2000 characters. Invalid input redirects back to the form with an error under each invalid field and the typed values kept. Valid input redirects to a thank-you page. No email is actually sent and nothing is stored.

## Testing

Automated tests for the contact form validation are plain PHP scripts with no dependencies. Run them from the project root:


php tests/run_tests.php


Each check prints PASS or FAIL, and the script exits with code 1 if any check fails.

## Continuous Integration

The workflow in .github/workflows/ci.yml runs on pushes to feature/** and bugfix/** branches, on pushes to main, and on pull requests targeting main. It checks out the code, sets up PHP 8.4 on an Ubuntu runner, runs php -l on every .php file, and then runs php tests/run_tests.php. A syntax error or a failing test fails the run.

## Project Structure


public/
  index.php          Landing page
  contact.php        Contact form handler
  thank-you.php      Confirmation page
  assets/css/        Stylesheets
  assets/js/         JavaScript
includes/
  header.php         Shared navigation header
  footer.php         Shared footer
src/
  validation.php     Contact form validation logic
tests/
  run_tests.php      Automated validation tests
.github/workflows/
  ci.yml             GitHub Actions CI workflow


## Team Workflow

- Every task has a Jira issue with a key in the format QUIC-n.
- Each feature or bug fix is developed on its own branch whose name includes the Jira key.
- Commit messages and pull request titles include the Jira key.
- Every pull request is reviewed and approved by the other team member before it is merged into main.
