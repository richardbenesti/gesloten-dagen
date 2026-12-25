Read README.md first. Rules for this repository:

- It is public: no customer names, passwords, tokens or server details.
- All plugin code stays in `gesloten-dagen.php`. No dependencies.
- Every change to the plugin raises `Version:`, adds a changelog entry in the file header and a check in `tests/test.php`.
- Run `./build.sh` before you push. Work on a branch and open a pull request; merging to `main` publishes a release.
- Keep saved settings working: new settings get a default in `defaults()` and are cleaned in `sanitize_settings()`.
- Text for users is in Dutch, including new changelog entries (WordPress shows them); code and comments are in English.
