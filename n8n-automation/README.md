# N8N Automation

Internal K&A Digital demonstration with fictional inputs.

Import workflow.json in a test n8n installation. Run it manually and verify reviewStatus is ready. It has no credentials, external systems, webhook, or activation setting.

Runtime check on n8n 2.42.6 imported the workflow and executed the manual path with networking disabled. The output contained `reviewStatus: ready`.
