# Self-hosted fonts

The pandey-health theme self-hosts its two typefaces. Place the `.woff2`
files in this directory with exactly these names; `assets/css/fonts.css`
references them by these paths.

| File                        | Family            | Weight |
|-----------------------------|-------------------|--------|
| schibsted-grotesk-500.woff2 | Schibsted Grotesk | 500    |
| schibsted-grotesk-700.woff2 | Schibsted Grotesk | 700    |
| ibm-plex-sans-400.woff2     | IBM Plex Sans     | 400    |
| ibm-plex-sans-500.woff2     | IBM Plex Sans     | 500    |

Both families are open source under the SIL Open Font License. Use the
`woff2` build only. Until the files are present the type stack falls back to
`system-ui` through the `--ph-font-*` tokens.
