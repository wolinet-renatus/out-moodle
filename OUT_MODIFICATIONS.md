# OUT Moodle (`out-moodle`) Modifications

Derived from upstream [Moodle](https://github.com/moodle/moodle) (`MOODLE_405_STABLE`) under the GNU General Public License v3 (`COPYING.txt`).

## Institutional Modifications (The Open University of Tanzania — IEMT)

1. **OUT Boost Child Theme (`theme/outboost/`)**:
   - Extends `theme_boost` with OUT visual colors (`#013BA6` navy, `#228DDD` sky blue, `#F4ED2D` gold accent) and institutional logo (`pix/logo.png`).
2. **Signed SSO Interoperability Plugin (`local/outsso/`)**:
   - Enables passwordless HMAC-SHA256 student/instructor handoff from `LMSOUT` into OUT Moodle courses and OER/H5P/SCORM activities.
3. **Sovereign RustFS & Docker Bridge Packaging (`Dockerfile.out`, `docker/`)**:
   - Pre-configures MariaDB, Redis MUC session cache, Catalyst `tool_objectfs` pointing to `out-rustfs`, and automated GHCR container publishing (`ghcr.io/wolinet-renatus/out-moodle`).
