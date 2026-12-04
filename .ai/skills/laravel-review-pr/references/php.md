# PHP checks

Use the repository's supported PHP version, formatter, and static-analysis configuration. Check types against actual inputs and parent signatures. Adding a typed property may be incompatible with an untyped framework parent. Treat formatting, naming, readonly, import style, and override attributes as conventions unless a concrete failure is demonstrated.

Verify language semantics before claiming runtime errors. Null coalescing can safely handle a missing property chain on its left operand; test the actual expression and fallback. A `switch` to `match` rewrite changes comparison strictness and exhaustiveness. Presence of `strict_types` does not reveal whether a formatter inserted it.

Determine types before recommending enum comparisons. Enum-cast values can be compared to instances; raw request input normally compares to a backed case's scalar `value`. Preserve intentionally restricted validation subsets.

Trace inheritance and traits before claiming a method is absent. Read explanations for existing analysis suppressions before recommending their removal; retain a finding only when supported by the actual code and tool configuration.
