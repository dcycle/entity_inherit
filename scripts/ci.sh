#!/bin/bash
#
# Run tests, meant to be run on GitHub Actions.
#
set -e

echo '=> Run fast tests.'
./scripts/test.sh

echo '=> Deploy a Drupal 11 environment.'
./scripts/deploy.sh 11

echo '=> End-to-end tests on D11.'
./scripts/end-to-end-tests.sh

echo '=> Tests on Drupal 11 environment.'
./scripts/test-running-environment.sh

echo '=> Destroy the Drupal 11 environment.'
./scripts/destroy.sh

echo '=> Deploy a Drupal 12 environment.'
./scripts/deploy.sh 12

echo '=> End-to-end tests on D12.'
./scripts/end-to-end-tests.sh

echo '=> Tests on Drupal 12 environment.'
./scripts/test-running-environment.sh

echo '=> Destroy the Drupal 12 environment.'
./scripts/destroy.sh
