# Tool Shed

A garden club, one shed and a lot of good tools: the members of your site lend their tools to each other.

Tool Shed is a small, complete module for XOOPS 4.0. It is the module of the guide *Getting Started*, and it is meant to be read: each file does one thing.

> **XOOPS 4.0 is not released yet.** This module needs it, so it cannot run on a public version of XOOPS before the Developer Preview, planned for January 2027.

## What it does

- Every member can offer a tool and borrow the tools of others for two weeks.
- The owner gets a private message when somebody borrows a tool.
- Two members who press the button in the same second cannot get the same tool.
- Programs can use the same rules through a small JSON API.
- Administrators see how many tools there are, how many are lent and which ones are overdue.

## Requirements

- XOOPS 4.0.0
- PHP 8.4

## Installation

1. Copy the folder `toolshed` into the folder `modules` of your site.
2. Open **System > Modules** and install Tool Shed.
3. Choose in **System > Groups** which groups may see the module.

## Where to look

| File | What you find there |
|---|---|
| `src/Tool.php` | The tool and the rules for lending it, without any XOOPS code |
| `index.php` | The page for members |
| `templates/toolshed_index.tpl` | The HTML of that page |
| `src/TellTheOwner.php` | Sends the private message when a tool is borrowed |
| `src/TellOtherModules.php` | Lets other modules hear about it, for example [Volunteers](https://github.com/XoopsModules/volunteers) |
| `api.php`, `src/Api` | The API for programs |
| `admin` | The administration with ModuleTools |
| `tests` | The rules as tests |

## The API

The address is `modules/toolshed/api.php`. Everybody may read. To change something, a member has to be signed in, and the request has to be JSON.

| Request | Body | Result |
|---|---|---|
| `GET api.php` | | The first 200 tools by name |
| `GET api.php?id=1` | | One tool |
| `POST api.php` | `{"name": "Hedge trimmer"}` | Offers a tool |
| `PUT api.php?id=1` | `{"mine": true}` | Borrows the tool, `false` gives it back |

## Tests

```bash
composer install
composer test:unit
```

## License

[GPL 2.0](LICENSE) or later