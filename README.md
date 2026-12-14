# Shopware’s sw_include test against Twig

This [Commitkin](https://www.commitkin.com) demo runs one existing Shopware unit test against [Twig #4825](https://github.com/twigphp/Twig/pull/4825) in [demo-twig](https://github.com/commitkin/demo-twig). It is an independent historical replay. Neither upstream project sponsors this demo.

The [unchanged test](https://github.com/shopware/shopware/blob/0f745771549884a4213db1182c77295e4c39fa33/tests/unit/Core/Framework/Adapter/Twig/Extension/TwigFeaturesWithInheritanceExtensionTest.php#L38-L44) renders `{{ sw_include("foo.html.twig") }}` through Shopware’s extension. Its original mock resolves the template to `bar.html.twig`. The expected output is `start content end`.

```sh
vendor/bin/phpunit --filter testRenderIncludeReferencingFromInheritedTemplate$ tests/unit/Core/Framework/Adapter/Twig/Extension/TwigFeaturesWithInheritanceExtensionTest.php
```

## Scope

All files under `tests/` and `src/` come unchanged from Shopware [0f7457715498](https://github.com/shopware/shopware/tree/0f745771549884a4213db1182c77295e4c39fa33), the base of [#18027](https://github.com/shopware/shopware/pull/18027). We copied only what the focused test needs, retained the MIT license and added a PHPUnit bootstrap to report paths and hashes of classes already loaded by the test. We did not run the Administration page described in [#18028](https://github.com/shopware/shopware/issues/18028) or the full suite.

Shopware had no root lockfile at this commit. We reconstructed a minimal Composer manifest from its PHP, Twig, Ramsey UUID, Symfony service contracts and PHPUnit constraints. We locked Twig to v3.27.1 for the baseline and kept the other 35 packages fixed. This is an isolated historical test environment.

Commitkin packages each Twig snapshot offline, installs it under the lock’s version label and checks the installed files against the ZIP. Both source builds identify themselves as 3.27.2-DEV. The runtime version, archive reference and CoreExtension.php hash distinguish the builds from the published release.

The [initial comparison](https://github.com/commitkin/demo-twig/pull/1/checks?check_run_id=151612821916) raised the same TypeError twice, but Twig included a new random template filename in each error. Commitkin classified those different diagnostics as flaky. For reproducible filenames, the bootstrap supplies fixed bytes to Shopware’s UUID generator on every attempt. The only UUID call in this test names the in-memory template. The test, template, extension and Twig code stay unchanged. No errors or results are rewritten.

For the separate control, replace only [TwigFeaturesWithInheritanceExtension.php](https://github.com/shopware/shopware/blob/e2ace2994b23d8ca4cab9d088423100072068807/src/Core/Framework/Adapter/Twig/Extension/TwigFeaturesWithInheritanceExtension.php) with the fixed file. This adds the Markup import and permits `string|Markup`. The separate change to a syntax error test is excluded.
