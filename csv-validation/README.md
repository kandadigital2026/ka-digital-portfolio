# CSV formatting sample

This is a synthetic catalogue demonstration prepared by K&A Digital. The input contains five records. The output keeps three. Whitespace is trimmed and the status vocabulary is lowercased. The second KAD-106 record is an identical duplicate and was removed. KAD-108 is excluded from the import because its required name is blank. Source values are preserved otherwise.

Acceptance readback verifies three data rows, three exact headers, unique nonblank SKUs, nonblank names, and statuses limited to active and retired. Removing ambiguous duplicates requires agreed buyer rules.

The preview below illustrates a separate internal preflight run. The before-and-after CSV files demonstrate the transformation described above.

![Internal preflight preview](validation-reference.png)
