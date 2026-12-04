# Packaging

## Repository layout

```
<plugin>.plg                       the manifest: version, package URL and MD5, CHANGES, install and remove scripts
build.sh                           packs source/<plugin>/ into <plugin>-<version>-noarch.txz
source/<plugin>/usr/local/emhttp/plugins/<plugin>/
  MyPlugin.page                    the page
  css/ js/ include/                the kit and the backend
  scripts/<plugin>                 the engine, if there is one
  README.md                        shown on Unraid's Plugins page
plugins/<plugin>.xml, ca_profile.xml   the Community Applications listing, if published there
```

The package mirrors target paths, so `source/<plugin>/usr/...` installs to `/usr/...`.

## The .plg

- XML. Never write a literal `<` or `&` in CHANGES; check the file parses on every build (a broken .plg can't be
  installed or updated).
- Entities at the top: `name`, `author`, `version` (a date, `YYYY.MM.DD`, with a letter for a second release that
  day), `pluginURL` (where Unraid checks for updates), `pkgURL` (the release asset), `pkgMD5`.
- `launch="Settings/MyPlugin"` opens the page from the Plugins tab; `icon` matches the page's `Icon`; `min` is the
  oldest Unraid version it was tested on.
- The install script runs `upgradepkg --install-new --reinstall`, removes older packages from the flash drive, and
  anything else needed (a symlink into `/usr/local/sbin`, `update_cron`). The remove script undoes all of it and
  leaves the user's settings unless they asked otherwise.

## Building

- Build with GNU tar for reproducible packages: sorted names, a fixed mtime (from the last commit), single-threaded
  xz. The same commit then always gives the same bytes and the same MD5.
- Strip macOS metadata (`._*`, `.DS_Store`) before packing.
- A local build on macOS has a different MD5 from the release build: put the local MD5 in the .plg only to test
  locally, and never commit it.

## Testing on a server

`plugin install` uses a package already in `/boot/config/plugins/<plugin>/` when its MD5 matches the .plg:

```bash
scp <plugin>-<version>-noarch.txz <plugin>.plg root@<server>:/boot/config/plugins/<plugin>/
ssh root@<server> plugin install /boot/config/plugins/<plugin>/<plugin>.plg forced
```

## Releases and Community Applications

- Users install from the Apps tab, which reads the .plg at `pluginURL` (usually the raw file on `main`). So the .plg
  on `main` is live for everyone: never push a version whose package doesn't exist yet. Tag, build and attach the
  package in one release, and set the MD5 from that build.
- Every release has release notes, in users' words ([writing](04-writing.md)), and the same text in CHANGES.
- Don't change `pluginURL`, the plugin name or the page's file name after publishing: installs and updates break.
- Listing screenshots use made-up data, never a real server's.
