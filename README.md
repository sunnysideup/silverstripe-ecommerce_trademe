# Silverstripe ecommerce trademe module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-ecommerce_trademe.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-ecommerce_trademe)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-ecommerce_trademe/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-ecommerce_trademe/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-ecommerce_trademe/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-ecommerce_trademe?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/ecommerce_trademe/version)](https://packagist.org/packages/sunnysideup/ecommerce_trademe)
[![License](https://poser.pugx.org/sunnysideup/ecommerce_trademe/license)](https://packagist.org/packages/sunnysideup/ecommerce_trademe)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/ecommerce_trademe/d/monthly)](https://packagist.org/packages/sunnysideup/ecommerce_trademe)


## TL;DR

For more information, please contact nicolaas @ sunnyside up.co.nz.  We have done some work on this.

### Outstanding issues (Silverstripe 6 review)
- src/Tasks/CreateTradeMeCsvTask.php: still tells users "Add ?details=1 to your URL" and links to old task URL; message needs updating for SS6 task runner (minor).
- whole module: not smoke-tested on an SS6 install (`dev/build`, controllers, templates) (minor).


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/ecommerce_trademe
```

### Configuration



In the `_config` folder you will find the `ecommerce_trademe.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `ecommerce_trademe.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
