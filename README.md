# Fieldnotes Lab — Registration Form Demo

A Web Technology assignment demo for a technical workshop registration flow. The page uses PHP to validate submitted information and return a formatted summary. The design is a separate warm editorial style, distinct from the companion portfolio.

## Built with

HTML, CSS, JavaScript, PHP 8.3, and Docker.

## Run locally

With PHP 8.3 installed, run `php -S localhost:8000` from this folder and open `http://localhost:8000`.

## Deploy on Render

The root `render.yaml` and `Dockerfile` define a Docker web service. Connect this repository to Render as a Blueprint and deploy the `mobasshir-registration-demo` service.

## Demo behavior

The form validates fields on the server, escapes user-entered text, and displays a registration summary in the response. It does not store or email submissions. Use sample details only; this page is not an active event registration service.
