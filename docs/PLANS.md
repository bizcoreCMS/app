# BIZCORE plans and add-ons

This document records the plan and add-on requirements for Prompt 5. The catalog is not yet implemented or stored in the application database. Future application features must read current plans, prices, and limits from the database rather than hard-coding these values.

## Approved initial plans

| Plan | Monthly | Yearly | Assistant per month | Storage | Team seats | White label | Support | Paid app downloads |
|---|---:|---:|---:|---:|---:|---|---|---|
| Free Trial (30 days) | $0 | n/a | 10 MB | 5 GB | 0 | No | Limited | No |
| Starter | $9.99 | $99.99 | 50 MB | 20 GB | 1 | No | Limited | Yes |
| Standard | $19.99 | $199.99 | 100 MB | 50 GB | 3 | No | 24 hour | Yes |
| Pro | $29.99 | $299.99 | 150 MB | 100 GB | 5 | Yes | 24 hour | Yes |
| Executive | $49.99 | $499.99 | 250 MB | 250 GB | 10 | Yes | 24 hour | Yes |
| Corporate PRO | $99.99 | $999.99 | 500 MB | 500 GB | 25 | Yes | 24 hour | Yes |

Paid app downloads are charged separately from a plan. A 24-hour support level means a first reply within 24 hours.

## Proposed recurring add-ons

The following add-on values are proposals from the project README, not approved catalog entries.

| Team seats (Standard and up) | Assistant | Storage |
|---|---|---|
| +5: $14.99/mo or $149.90/yr | +10 MB: $1.99/mo or $19.90/yr | +10 GB: $1.99/mo or $19.90/yr |
| +10: $24.99/mo or $249.90/yr | +25 MB: $3.99/mo or $39.90/yr | +25 GB: $3.99/mo or $39.90/yr |
| +15: $34.99/mo or $349.90/yr | +50 MB: $6.99/mo or $69.90/yr | +50 GB: $6.99/mo or $69.90/yr |
| +25: $49.99/mo or $499.90/yr | +100 MB: $12.99/mo or $129.90/yr | +100 GB: $12.99/mo or $129.90/yr |
| | +250 MB: $29.99/mo or $299.90/yr | +250 GB: $29.99/mo or $299.90/yr |

## Change and billing rules

- A plan price change applies to new customers only unless the owner approves changing existing subscriptions.
- When Stripe billing is implemented, create a new Stripe Price for a price change; do not edit an existing Stripe Price. Confirm that the Stripe and database records match.
- Yearly subscriptions count as one-twelfth of their annual amount per month when calculating monthly recurring revenue.
- Estimate profit at full use only from available cost data. The warning threshold must be set by the owner; no threshold is specified here.
- Do not enable live payments or paid services without owner approval.
