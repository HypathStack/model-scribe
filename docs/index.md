---
layout: home
hero:
  name: ModelScribe
  text: Audit logs for Laravel
  tagline: Record changes to your Eloquent models and send them to a database, a log channel, or your own driver.
  image:
    src: /logo-full.png
    alt: ModelScribe
  actions:
    - theme: brand
      text: Get started
      link: /guide/installation
    - theme: alt
      text: View on GitHub
      link: https://github.com/HypathStack/model-scribe
features:
  - title: One trait
    details: Add HasAuditLog to a model to record created, updated and deleted events.
    link: /guide/auditing-models
  - title: Drivers
    details: database, file and stack are built in. Register your own for other targets.
    link: /guide/drivers
  - title: Multi-table routing
    details: Keep each business domain in its own table or connection.
    link: /guide/routing
  - title: Retention
    details: Keep records forever, for a number of days, or the latest N per table.
    link: /guide/pruning
---
