# ZAP by Checkmarx Scanning Report

ZAP by [Checkmarx](https://checkmarx.com/).


## Summary of Alerts

| Risk Level | Number of Alerts |
| --- | --- |
| High | 1 |
| Medium | 7 |
| Low | 8 |
| Informational | 8 |




## Insights

| Level | Reason | Site | Description | Statistic |
| --- | --- | --- | --- | --- |
| Low | Warning |  | ZAP errors logged - see the zap.log file for details | 391    |
| Low | Warning |  | ZAP warnings logged - see the zap.log file for details | 4    |
| Info | Informational |  | Percentage of network failures | 50 % |
| Info | Informational | https://localhost | Percentage of responses with status code 2xx | 90 % |
| Info | Informational | https://localhost | Percentage of responses with status code 3xx | 6 % |
| Info | Informational | https://localhost | Percentage of responses with status code 4xx | 2 % |
| Info | Informational | https://localhost | Percentage of endpoints with content type application/json | 9 % |
| Info | Informational | https://localhost | Percentage of endpoints with content type application/rss+xml | 5 % |
| Info | Informational | https://localhost | Percentage of endpoints with content type application/xml | 1 % |
| Info | Informational | https://localhost | Percentage of endpoints with content type image/png | 16 % |
| Info | Informational | https://localhost | Percentage of endpoints with content type text/css | 8 % |
| Info | Informational | https://localhost | Percentage of endpoints with content type text/html | 28 % |
| Info | Informational | https://localhost | Percentage of endpoints with content type text/javascript | 27 % |
| Info | Informational | https://localhost | Percentage of endpoints with content type text/plain | 6 % |
| Info | Informational | https://localhost | Percentage of endpoints with method GET | 95 % |
| Info | Informational | https://localhost | Percentage of endpoints with method POST | 4 % |
| Info | Informational | https://localhost | Count of total endpoints | 319    |
| Info | Informational | https://localhost | Percentage of slow responses | 47 % |







## Alerts

| Name | Risk Level | Number of Instances |
| --- | --- | --- |
| Apache HTTP Server Version with Known Vulnerabilities | High | 1 |
| Absence of Anti-CSRF Tokens | Medium | Systemic |
| CSP: Failure to Define Directive with No Fallback | Medium | Systemic |
| CSP: Wildcard Directive | Medium | Systemic |
| CSP: script-src unsafe-inline | Medium | Systemic |
| CSP: style-src unsafe-inline | Medium | Systemic |
| Content Security Policy (CSP) Header Not Set | Medium | Systemic |
| Missing Anti-clickjacking Header | Medium | Systemic |
| Cookie No HttpOnly Flag | Low | Systemic |
| Cookie Without Secure Flag | Low | Systemic |
| Cookie without SameSite Attribute | Low | Systemic |
| In Page Banner Information Leak | Low | 3 |
| Server Leaks Version Information via "Server" HTTP Response Header Field | Low | Systemic |
| Strict-Transport-Security Header Not Set | Low | Systemic |
| Timestamp Disclosure - Unix | Low | Systemic |
| X-Content-Type-Options Header Missing | Low | Systemic |
| Authentication Request Identified | Informational | 2 |
| Charset Mismatch | Informational | 1 |
| Cookie Poisoning | Informational | 2 |
| Information Disclosure - Suspicious Comments | Informational | 1 |
| Modern Web Application | Informational | Systemic |
| Re-examine Cache-control Directives | Informational | Systemic |
| Session Management Response Identified | Informational | 19 |
| User Controllable HTML Element Attribute (Potential XSS) | Informational | 38 |




## Alert Detail



### [ Apache HTTP Server Version with Known Vulnerabilities ](https://www.zaproxy.org/docs/alerts/20020/)



##### High (Low)

### Description

The server disclosed the version of a server side technology it is running via an HTTP response header, and that version is affected by known vulnerabilities. The version, header and vulnerabilities, listed by severity, are given in the other info. See the references for the details of each.
Note that some distributions backport security fixes without changing the version number, so check whether the fixes have actually been applied before reporting these as confirmed.

* URL: https://localhost/sitemap.xml
  * Node Name: `https://localhost/sitemap.xml`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58`
  * Other Info: `The server disclosed that it is running Apache HTTP Server version 2.4.58 via the "Server" HTTP response header.

The version is followed by "Ubuntu", so this is probably a distribution package. Distributions usually backport security fixes without changing the version, so some or all of the vulnerabilities listed may already be fixed.

68 known vulnerabilities: 1 critical, 7 high, 25 medium, 35 low.

Critical: CVE-2026-119618

High: CVE-2024-38472, CVE-2024-38474, CVE-2024-38475, CVE-2024-38476, CVE-2024-38477, CVE-2024-40898, CVE-2026-106023

Medium: CVE-2023-38709, CVE-2024-27316, CVE-2024-38473, CVE-2024-39573, CVE-2024-42516, CVE-2024-43394, CVE-2025-23048, CVE-2025-49812, CVE-2025-53020, CVE-2025-58098, CVE-2025-59775, CVE-2025-66200, CVE-2026-24072, CVE-2026-33006, CVE-2026-34355, CVE-2026-42528, CVE-2026-42535, CVE-2026-43951, CVE-2026-44119, CVE-2026-44186, CVE-2026-49975, CVE-2026-57941, CVE-2026-59685, CVE-2026-63292, CVE-2026-93546

Low: CVE-2024-24795, CVE-2024-36387, CVE-2024-43204, CVE-2024-47252, CVE-2025-49630, CVE-2025-55753, CVE-2025-65082, CVE-2026-28780, CVE-2026-29167, CVE-2026-29168, CVE-2026-29169, CVE-2026-29170, CVE-2026-33007, CVE-2026-33523, CVE-2026-33857, CVE-2026-34032, CVE-2026-34059, CVE-2026-34356, CVE-2026-42536, CVE-2026-44185, CVE-2026-44631, CVE-2026-46729, CVE-2026-47360, CVE-2026-48005, CVE-2026-48913, CVE-2026-56153, CVE-2026-56154, CVE-2026-58415, CVE-2026-59797, CVE-2026-63045, CVE-2026-63686, CVE-2026-63718, CVE-2026-73636, CVE-2026-73637, CVE-2026-79768`


Instances: 1

### Solution

Upgrade Apache HTTP Server to a supported version which includes fixes for the listed vulnerabilities. Also configure the server not to disclose its version, e.g. by setting "ServerTokens Prod" and "ServerSignature Off".

### Reference


* [ https://httpd.apache.org/security/vulnerabilities_24.html ](https://httpd.apache.org/security/vulnerabilities_24.html)
* [ https://httpd.apache.org/security/ ](https://httpd.apache.org/security/)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-119618 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-119618)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38472 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38472)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38474 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38474)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38475 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38475)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38476 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38476)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38477 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38477)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-40898 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-40898)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-106023 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-106023)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2023-38709 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2023-38709)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-27316 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-27316)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38473 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-38473)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-39573 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-39573)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-42516 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-42516)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-43394 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-43394)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-23048 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-23048)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-49812 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-49812)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-53020 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-53020)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-58098 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-58098)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-59775 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-59775)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-66200 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-66200)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-24072 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-24072)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-33006 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-33006)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-34355 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-34355)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-42528 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-42528)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-42535 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-42535)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-43951 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-43951)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-44119 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-44119)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-44186 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-44186)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-49975 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-49975)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-57941 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-57941)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-59685 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-59685)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-63292 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-63292)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-93546 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-93546)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-24795 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-24795)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-36387 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-36387)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-43204 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-43204)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-47252 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2024-47252)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-49630 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-49630)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-55753 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-55753)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-65082 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2025-65082)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-28780 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-28780)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-29167 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-29167)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-29168 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-29168)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-29169 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-29169)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-29170 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-29170)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-33007 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-33007)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-33523 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-33523)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-33857 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-33857)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-34032 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-34032)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-34059 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-34059)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-34356 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-34356)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-42536 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-42536)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-44185 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-44185)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-44631 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-44631)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-46729 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-46729)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-47360 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-47360)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-48005 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-48005)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-48913 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-48913)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-56153 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-56153)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-56154 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-56154)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-58415 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-58415)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-59797 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-59797)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-63045 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-63045)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-63686 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-63686)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-63718 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-63718)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-73636 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-73636)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-73637 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-73637)
* [ https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-79768 ](https://www.zaproxy.org/docs/desktop/addons/passive-scan-rules/apache-known-vulnerabilities/#cve-2026-79768)


#### CWE Id: [ 1395 ](https://cwe.mitre.org/data/definitions/1395.html)


#### WASC Id: 13

#### Source ID: 3

### [ Absence of Anti-CSRF Tokens ](https://www.zaproxy.org/docs/alerts/10202/)



##### Medium (Low)

### Description

No Anti-CSRF tokens were found in a HTML submission form.
A cross-site request forgery is an attack that involves forcing a victim to send an HTTP request to a target destination without their knowledge or intent in order to perform an action as the victim. The underlying cause is application functionality using predictable URL/form actions in a repeatable way. The nature of the attack is that CSRF exploits the trust that a web site has for a user. By contrast, cross-site scripting (XSS) exploits the trust that a user has for a web site. Like XSS, CSRF attacks are not necessarily cross-site, but they can be. Cross-site request forgery is also known as CSRF, XSRF, one-click attack, session riding, confused deputy, and sea surf.

CSRF attacks are effective in a number of situations, including:
    * The victim has an active session on the target site.
    * The victim is authenticated via HTTP auth on the target site.
    * The victim is on the same local network as the target site.

CSRF has primarily been used to perform an action against a target site using the victim's privileges, but recent techniques have been discovered to disclose information by gaining access to the response. The risk of information disclosure is dramatically increased when the target site is vulnerable to XSS, because XSS can be used as a platform for CSRF, allowing the attack to operate within the bounds of the same-origin policy.

* URL: https://localhost/kontakt/
  * Node Name: `https://localhost/kontakt/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<form action="/kontakt/#wpcf7-f11-p18-o1" method="post" class="wpcf7-form init" aria-label="Contact form" novalidate="novalidate" data-status="init">`
  * Other Info: `No known Anti-CSRF token [anticsrf, CSRFToken, __RequestVerificationToken, csrfmiddlewaretoken, authenticity_token, OWASP_CSRFTOKEN, anoncsrf, csrf_token, _csrf, _csrfSecret, __csrf_magic, CSRF, _token, _csrf_token, _csrfToken] was found in the following HTML form: [Form 1: "_wpcf7" "_wpcf7_container_post" "_wpcf7_locale" "_wpcf7_posted_data_hash" "_wpcf7_unit_tag" "_wpcf7_version" "your-email" "your-name" "zgoda-rodo" ].`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<form class="woocommerce-form woocommerce-form-login login" method="post" novalidate>`
  * Other Info: `No known Anti-CSRF token [anticsrf, CSRFToken, __RequestVerificationToken, csrfmiddlewaretoken, authenticity_token, OWASP_CSRFTOKEN, anoncsrf, csrf_token, _csrf, _csrfSecret, __csrf_magic, CSRF, _token, _csrf_token, _csrfToken] was found in the following HTML form: [Form 1: "_wp_http_referer" "password" "rememberme" "username" "woocommerce-login-nonce" ].`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<form method="post" class="woocommerce-form woocommerce-form-register register"  >`
  * Other Info: `No known Anti-CSRF token [anticsrf, CSRFToken, __RequestVerificationToken, csrfmiddlewaretoken, authenticity_token, OWASP_CSRFTOKEN, anoncsrf, csrf_token, _csrf, _csrfSecret, __csrf_magic, CSRF, _token, _csrf_token, _csrfToken] was found in the following HTML form: [Form 2: "_wp_http_referer" "reg_email" "woocommerce-register-nonce" ].`
* URL: https://localhost/produkt/stabilizator-stawu-kolanowego/
  * Node Name: `https://localhost/produkt/stabilizator-stawu-kolanowego/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<form action="https://localhost/wp-comments-post.php" method="post" id="commentform" class="comment-form">`
  * Other Info: `No known Anti-CSRF token [anticsrf, CSRFToken, __RequestVerificationToken, csrfmiddlewaretoken, authenticity_token, OWASP_CSRFTOKEN, anoncsrf, csrf_token, _csrf, _csrfSecret, __csrf_magic, CSRF, _token, _csrf_token, _csrfToken] was found in the following HTML form: [Form 2: "author" "comment_parent" "comment_post_ID" "email" "submit" "wp-comment-cookies-consent" ].`
* URL: https://localhost/produkt/stabilizator-stawu-kolanowego/
  * Node Name: `https://localhost/produkt/stabilizator-stawu-kolanowego/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<form class="variations_form cart" action="https://localhost/produkt/stabilizator-stawu-kolanowego/" method="post" enctype='multipart/form-data' data-product_id="57" data-product_variations="[{&quot;attributes&quot;:{&quot;attribute_rozmiar&quot;:&quot;S&quot;},&quot;availability_html&quot;:&quot;&lt;p class=\&quot;stock in-stock\&quot;&gt;5 in stock&lt;\/p&gt;\n&quot;,&quot;backorders_allowed&quot;:false,&quot;dimensions&quot;:{&quot;length&quot;:&quot;&quot;,&quot;width&quot;:&quot;&quot;,&quot;height&quot;:&quot;&quot;},&quot;dimensions_html&quot;:&quot;N\/A&quot;,&quot;display_price&quot;:119,&quot;display_regular_price&quot;:119,&quot;gallery_image_ids&quot;:[],&quot;gallery_images_html&quot;:&quot;&quot;,&quot;image&quot;:{&quot;title&quot;:&quot;Granatowy stabilizator kolana z otworem na rzepk\u0119 i dwoma paskami&quot;,&quot;caption&quot;:&quot;Ilustracja pogl\u0105dowa (w\u0142asna, CC0, przygotowana z pomoc\u0105 AI).&quot;,&quot;url&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png&quot;,&quot;alt&quot;:&quot;Granatowy stabilizator kolana z otworem na rzepk\u0119 i dwoma paskami&quot;,&quot;src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-600x600.png&quot;,&quot;srcset&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-600x600.png 600w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-300x300.png 300w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-150x150.png 150w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-768x768.png 768w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-100x100.png 100w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png 800w&quot;,&quot;sizes&quot;:&quot;(max-width: 600px) 100vw, 600px&quot;,&quot;full_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png&quot;,&quot;full_src_w&quot;:800,&quot;full_src_h&quot;:800,&quot;gallery_thumbnail_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-100x100.png&quot;,&quot;gallery_thumbnail_src_w&quot;:100,&quot;gallery_thumbnail_src_h&quot;:100,&quot;thumb_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-300x300.png&quot;,&quot;thumb_src_w&quot;:300,&quot;thumb_src_h&quot;:300,&quot;src_w&quot;:600,&quot;src_h&quot;:600},&quot;image_id&quot;:56,&quot;is_downloadable&quot;:false,&quot;is_in_stock&quot;:true,&quot;is_purchasable&quot;:true,&quot;is_sold_individually&quot;:&quot;no&quot;,&quot;is_virtual&quot;:false,&quot;max_qty&quot;:5,&quot;min_qty&quot;:1,&quot;price_html&quot;:&quot;&lt;span class=\&quot;price\&quot;&gt;&lt;span class=\&quot;woocommerce-Price-amount amount\&quot;&gt;&lt;bdi&gt;119,00&amp;nbsp;&lt;span class=\&quot;woocommerce-Price-currencySymbol\&quot; translate=\&quot;no\&quot; dir=\&quot;auto\&quot;&gt;&amp;#122;&amp;#322;&lt;\/span&gt;&lt;\/bdi&gt;&lt;\/span&gt; &lt;small class=\&quot;woocommerce-price-suffix\&quot;&gt;brutto&lt;\/small&gt;&lt;\/span&gt;&quot;,&quot;sku&quot;:&quot;RZ-STAB-S&quot;,&quot;variation_description&quot;:&quot;&quot;,&quot;variation_id&quot;:58,&quot;variation_is_active&quot;:true,&quot;variation_is_visible&quot;:true,&quot;weight&quot;:&quot;&quot;,&quot;weight_html&quot;:&quot;N\/A&quot;},{&quot;attributes&quot;:{&quot;attribute_rozmiar&quot;:&quot;M&quot;},&quot;availability_html&quot;:&quot;&lt;p class=\&quot;stock in-stock\&quot;&gt;7 in stock&lt;\/p&gt;\n&quot;,&quot;backorders_allowed&quot;:false,&quot;dimensions&quot;:{&quot;length&quot;:&quot;&quot;,&quot;width&quot;:&quot;&quot;,&quot;height&quot;:&quot;&quot;},&quot;dimensions_html&quot;:&quot;N\/A&quot;,&quot;display_price&quot;:119,&quot;display_regular_price&quot;:119,&quot;gallery_image_ids&quot;:[],&quot;gallery_images_html&quot;:&quot;&quot;,&quot;image&quot;:{&quot;title&quot;:&quot;Granatowy stabilizator kolana z otworem na rzepk\u0119 i dwoma paskami&quot;,&quot;caption&quot;:&quot;Ilustracja pogl\u0105dowa (w\u0142asna, CC0, przygotowana z pomoc\u0105 AI).&quot;,&quot;url&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png&quot;,&quot;alt&quot;:&quot;Granatowy stabilizator kolana z otworem na rzepk\u0119 i dwoma paskami&quot;,&quot;src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-600x600.png&quot;,&quot;srcset&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-600x600.png 600w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-300x300.png 300w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-150x150.png 150w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-768x768.png 768w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-100x100.png 100w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png 800w&quot;,&quot;sizes&quot;:&quot;(max-width: 600px) 100vw, 600px&quot;,&quot;full_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png&quot;,&quot;full_src_w&quot;:800,&quot;full_src_h&quot;:800,&quot;gallery_thumbnail_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-100x100.png&quot;,&quot;gallery_thumbnail_src_w&quot;:100,&quot;gallery_thumbnail_src_h&quot;:100,&quot;thumb_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-300x300.png&quot;,&quot;thumb_src_w&quot;:300,&quot;thumb_src_h&quot;:300,&quot;src_w&quot;:600,&quot;src_h&quot;:600},&quot;image_id&quot;:56,&quot;is_downloadable&quot;:false,&quot;is_in_stock&quot;:true,&quot;is_purchasable&quot;:true,&quot;is_sold_individually&quot;:&quot;no&quot;,&quot;is_virtual&quot;:false,&quot;max_qty&quot;:7,&quot;min_qty&quot;:1,&quot;price_html&quot;:&quot;&lt;span class=\&quot;price\&quot;&gt;&lt;span class=\&quot;woocommerce-Price-amount amount\&quot;&gt;&lt;bdi&gt;119,00&amp;nbsp;&lt;span class=\&quot;woocommerce-Price-currencySymbol\&quot; translate=\&quot;no\&quot; dir=\&quot;auto\&quot;&gt;&amp;#122;&amp;#322;&lt;\/span&gt;&lt;\/bdi&gt;&lt;\/span&gt; &lt;small class=\&quot;woocommerce-price-suffix\&quot;&gt;brutto&lt;\/small&gt;&lt;\/span&gt;&quot;,&quot;sku&quot;:&quot;RZ-STAB-M&quot;,&quot;variation_description&quot;:&quot;&quot;,&quot;variation_id&quot;:59,&quot;variation_is_active&quot;:true,&quot;variation_is_visible&quot;:true,&quot;weight&quot;:&quot;&quot;,&quot;weight_html&quot;:&quot;N\/A&quot;},{&quot;attributes&quot;:{&quot;attribute_rozmiar&quot;:&quot;L&quot;},&quot;availability_html&quot;:&quot;&lt;p class=\&quot;stock in-stock\&quot;&gt;4 in stock&lt;\/p&gt;\n&quot;,&quot;backorders_allowed&quot;:false,&quot;dimensions&quot;:{&quot;length&quot;:&quot;&quot;,&quot;width&quot;:&quot;&quot;,&quot;height&quot;:&quot;&quot;},&quot;dimensions_html&quot;:&quot;N\/A&quot;,&quot;display_price&quot;:129,&quot;display_regular_price&quot;:129,&quot;gallery_image_ids&quot;:[],&quot;gallery_images_html&quot;:&quot;&quot;,&quot;image&quot;:{&quot;title&quot;:&quot;Granatowy stabilizator kolana z otworem na rzepk\u0119 i dwoma paskami&quot;,&quot;caption&quot;:&quot;Ilustracja pogl\u0105dowa (w\u0142asna, CC0, przygotowana z pomoc\u0105 AI).&quot;,&quot;url&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png&quot;,&quot;alt&quot;:&quot;Granatowy stabilizator kolana z otworem na rzepk\u0119 i dwoma paskami&quot;,&quot;src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-600x600.png&quot;,&quot;srcset&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-600x600.png 600w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-300x300.png 300w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-150x150.png 150w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-768x768.png 768w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-100x100.png 100w, https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png 800w&quot;,&quot;sizes&quot;:&quot;(max-width: 600px) 100vw, 600px&quot;,&quot;full_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana.png&quot;,&quot;full_src_w&quot;:800,&quot;full_src_h&quot;:800,&quot;gallery_thumbnail_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-100x100.png&quot;,&quot;gallery_thumbnail_src_w&quot;:100,&quot;gallery_thumbnail_src_h&quot;:100,&quot;thumb_src&quot;:&quot;https:\/\/localhost\/wp-content\/uploads\/2026\/12\/stabilizator-kolana-300x300.png&quot;,&quot;thumb_src_w&quot;:300,&quot;thumb_src_h&quot;:300,&quot;src_w&quot;:600,&quot;src_h&quot;:600},&quot;image_id&quot;:56,&quot;is_downloadable&quot;:false,&quot;is_in_stock&quot;:true,&quot;is_purchasable&quot;:true,&quot;is_sold_individually&quot;:&quot;no&quot;,&quot;is_virtual&quot;:false,&quot;max_qty&quot;:4,&quot;min_qty&quot;:1,&quot;price_html&quot;:&quot;&lt;span class=\&quot;price\&quot;&gt;&lt;span class=\&quot;woocommerce-Price-amount amount\&quot;&gt;&lt;bdi&gt;129,00&amp;nbsp;&lt;span class=\&quot;woocommerce-Price-currencySymbol\&quot; translate=\&quot;no\&quot; dir=\&quot;auto\&quot;&gt;&amp;#122;&amp;#322;&lt;\/span&gt;&lt;\/bdi&gt;&lt;\/span&gt; &lt;small class=\&quot;woocommerce-price-suffix\&quot;&gt;brutto&lt;\/small&gt;&lt;\/span&gt;&quot;,&quot;sku&quot;:&quot;RZ-STAB-L&quot;,&quot;variation_description&quot;:&quot;&quot;,&quot;variation_id&quot;:60,&quot;variation_is_active&quot;:true,&quot;variation_is_visible&quot;:true,&quot;weight&quot;:&quot;&quot;,&quot;weight_html&quot;:&quot;N\/A&quot;}]">`
  * Other Info: `No known Anti-CSRF token [anticsrf, CSRFToken, __RequestVerificationToken, csrfmiddlewaretoken, authenticity_token, OWASP_CSRFTOKEN, anoncsrf, csrf_token, _csrf, _csrfSecret, __csrf_magic, CSRF, _token, _csrf_token, _csrfToken] was found in the following HTML form: [Form 1: "add-to-cart" "product_id" "quantity_6b264a57d5c33" "variation_id" ].`

Instances: Systemic


### Solution

Phase: Architecture and Design
Use a vetted library or framework that does not allow this weakness to occur or provides constructs that make this weakness easier to avoid.
For example, use anti-CSRF packages such as the OWASP CSRFGuard.

Phase: Implementation
Ensure that your application is free of cross-site scripting issues, because most CSRF defenses can be bypassed using attacker-controlled script.

Phase: Architecture and Design
Generate a unique nonce for each form, place the nonce into the form, and verify the nonce upon receipt of the form. Be sure that the nonce is not predictable (CWE-330).
Note that this can be bypassed using XSS.

Identify especially dangerous operations. When the user performs a dangerous operation, send a separate confirmation request to ensure that the user intended to perform that operation.
Note that this can be bypassed using XSS.

Use the ESAPI Session Management control.
This control includes a component for CSRF.

Do not use the GET method for any request that triggers a state change.

Phase: Implementation
Check the HTTP Referer header to see if the request originated from an expected page. This could break legitimate functionality, because users or proxies may have disabled sending the Referer for privacy reasons.

### Reference


* [ https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html ](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
* [ https://cwe.mitre.org/data/definitions/352.html ](https://cwe.mitre.org/data/definitions/352.html)


#### CWE Id: [ 352 ](https://cwe.mitre.org/data/definitions/352.html)


#### WASC Id: 9

#### Source ID: 3

### [ CSP: Failure to Define Directive with No Fallback ](https://www.zaproxy.org/docs/alerts/10055/)



##### Medium (High)

### Description

The Content Security Policy fails to define one of the directives that has no fallback. Missing/excluding them is the same as allowing anything.

* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The directive(s): form-action, base-uri is/are among the directives that do not fallback to default-src.`
* URL: https://localhost/moje-konto/lost-password/
  * Node Name: `https://localhost/moje-konto/lost-password/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The directive(s): form-action, base-uri is/are among the directives that do not fallback to default-src.`
* URL: https://localhost/zamowienie/
  * Node Name: `https://localhost/zamowienie/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The directive(s): form-action, base-uri is/are among the directives that do not fallback to default-src.`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,email,register,woocommerce-register-nonce)`
  * Method: `POST`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The directive(s): form-action, base-uri is/are among the directives that do not fallback to default-src.`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The directive(s): form-action, base-uri is/are among the directives that do not fallback to default-src.`

Instances: Systemic


### Solution

Ensure that your web server, application server, load balancer, etc. is properly configured to set the Content-Security-Policy header.

### Reference


* [ https://www.w3.org/TR/CSP/ ](https://www.w3.org/TR/CSP/)
* [ https://caniuse.com/#search=content+security+policy ](https://caniuse.com/#search=content+security+policy)
* [ https://content-security-policy.com/ ](https://content-security-policy.com/)
* [ https://github.com/HtmlUnit/htmlunit-csp ](https://github.com/HtmlUnit/htmlunit-csp)
* [ https://web.dev/articles/csp#resource-options ](https://web.dev/articles/csp#resource-options)


#### CWE Id: [ 693 ](https://cwe.mitre.org/data/definitions/693.html)


#### WASC Id: 15

#### Source ID: 3

### [ CSP: Wildcard Directive ](https://www.zaproxy.org/docs/alerts/10055/)



##### Medium (High)

### Description

Content Security Policy (CSP) is an added layer of security that helps to detect and mitigate certain types of attacks. Including (but not limited to) Cross Site Scripting (XSS), and data injection attacks. These attacks are used for everything from data theft to site defacement or distribution of malware. CSP provides a set of standard HTTP headers that allow website owners to declare approved sources of content that browsers should be allowed to load on that page — covered types are JavaScript, CSS, HTML frames, fonts, images and embeddable objects such as Java applets, ActiveX, audio and video files.

* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The following directives either allow wildcard sources (or ancestors), are not defined, or are overly broadly defined:
script-src, style-src, img-src, connect-src, frame-src, font-src, media-src, object-src, manifest-src, worker-src`
* URL: https://localhost/moje-konto/lost-password/
  * Node Name: `https://localhost/moje-konto/lost-password/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The following directives either allow wildcard sources (or ancestors), are not defined, or are overly broadly defined:
script-src, style-src, img-src, connect-src, frame-src, font-src, media-src, object-src, manifest-src, worker-src`
* URL: https://localhost/zamowienie/
  * Node Name: `https://localhost/zamowienie/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The following directives either allow wildcard sources (or ancestors), are not defined, or are overly broadly defined:
script-src, style-src, img-src, connect-src, frame-src, font-src, media-src, object-src, manifest-src, worker-src`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,email,register,woocommerce-register-nonce)`
  * Method: `POST`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The following directives either allow wildcard sources (or ancestors), are not defined, or are overly broadly defined:
script-src, style-src, img-src, connect-src, frame-src, font-src, media-src, object-src, manifest-src, worker-src`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `The following directives either allow wildcard sources (or ancestors), are not defined, or are overly broadly defined:
script-src, style-src, img-src, connect-src, frame-src, font-src, media-src, object-src, manifest-src, worker-src`

Instances: Systemic


### Solution

Ensure that your web server, application server, load balancer, etc. is properly configured to set the Content-Security-Policy header.

### Reference


* [ https://www.w3.org/TR/CSP/ ](https://www.w3.org/TR/CSP/)
* [ https://caniuse.com/#search=content+security+policy ](https://caniuse.com/#search=content+security+policy)
* [ https://content-security-policy.com/ ](https://content-security-policy.com/)
* [ https://github.com/HtmlUnit/htmlunit-csp ](https://github.com/HtmlUnit/htmlunit-csp)
* [ https://web.dev/articles/csp#resource-options ](https://web.dev/articles/csp#resource-options)


#### CWE Id: [ 693 ](https://cwe.mitre.org/data/definitions/693.html)


#### WASC Id: 15

#### Source ID: 3

### [ CSP: script-src unsafe-inline ](https://www.zaproxy.org/docs/alerts/10055/)



##### Medium (High)

### Description

Content Security Policy (CSP) is an added layer of security that helps to detect and mitigate certain types of attacks. Including (but not limited to) Cross Site Scripting (XSS), and data injection attacks. These attacks are used for everything from data theft to site defacement or distribution of malware. CSP provides a set of standard HTTP headers that allow website owners to declare approved sources of content that browsers should be allowed to load on that page — covered types are JavaScript, CSS, HTML frames, fonts, images and embeddable objects such as Java applets, ActiveX, audio and video files.

* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `script-src includes unsafe-inline.`
* URL: https://localhost/moje-konto/lost-password/
  * Node Name: `https://localhost/moje-konto/lost-password/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `script-src includes unsafe-inline.`
* URL: https://localhost/zamowienie/
  * Node Name: `https://localhost/zamowienie/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `script-src includes unsafe-inline.`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,email,register,woocommerce-register-nonce)`
  * Method: `POST`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `script-src includes unsafe-inline.`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `script-src includes unsafe-inline.`

Instances: Systemic


### Solution

Ensure that your web server, application server, load balancer, etc. is properly configured to set the Content-Security-Policy header.

### Reference


* [ https://www.w3.org/TR/CSP/ ](https://www.w3.org/TR/CSP/)
* [ https://caniuse.com/#search=content+security+policy ](https://caniuse.com/#search=content+security+policy)
* [ https://content-security-policy.com/ ](https://content-security-policy.com/)
* [ https://github.com/HtmlUnit/htmlunit-csp ](https://github.com/HtmlUnit/htmlunit-csp)
* [ https://web.dev/articles/csp#resource-options ](https://web.dev/articles/csp#resource-options)


#### CWE Id: [ 693 ](https://cwe.mitre.org/data/definitions/693.html)


#### WASC Id: 15

#### Source ID: 3

### [ CSP: style-src unsafe-inline ](https://www.zaproxy.org/docs/alerts/10055/)



##### Medium (High)

### Description

Content Security Policy (CSP) is an added layer of security that helps to detect and mitigate certain types of attacks. Including (but not limited to) Cross Site Scripting (XSS), and data injection attacks. These attacks are used for everything from data theft to site defacement or distribution of malware. CSP provides a set of standard HTTP headers that allow website owners to declare approved sources of content that browsers should be allowed to load on that page — covered types are JavaScript, CSS, HTML frames, fonts, images and embeddable objects such as Java applets, ActiveX, audio and video files.

* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `style-src includes unsafe-inline.`
* URL: https://localhost/moje-konto/lost-password/
  * Node Name: `https://localhost/moje-konto/lost-password/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `style-src includes unsafe-inline.`
* URL: https://localhost/zamowienie/
  * Node Name: `https://localhost/zamowienie/`
  * Method: `GET`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `style-src includes unsafe-inline.`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,email,register,woocommerce-register-nonce)`
  * Method: `POST`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `style-src includes unsafe-inline.`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `Content-Security-Policy`
  * Attack: ``
  * Evidence: `frame-ancestors 'self';`
  * Other Info: `style-src includes unsafe-inline.`

Instances: Systemic


### Solution

Ensure that your web server, application server, load balancer, etc. is properly configured to set the Content-Security-Policy header.

### Reference


* [ https://www.w3.org/TR/CSP/ ](https://www.w3.org/TR/CSP/)
* [ https://caniuse.com/#search=content+security+policy ](https://caniuse.com/#search=content+security+policy)
* [ https://content-security-policy.com/ ](https://content-security-policy.com/)
* [ https://github.com/HtmlUnit/htmlunit-csp ](https://github.com/HtmlUnit/htmlunit-csp)
* [ https://web.dev/articles/csp#resource-options ](https://web.dev/articles/csp#resource-options)


#### CWE Id: [ 693 ](https://cwe.mitre.org/data/definitions/693.html)


#### WASC Id: 15

#### Source ID: 3

### [ Content Security Policy (CSP) Header Not Set ](https://www.zaproxy.org/docs/alerts/10038/)



##### Medium (High)

### Description

Content Security Policy (CSP) is an added layer of security that helps to detect and mitigate certain types of attacks, including Cross Site Scripting (XSS) and data injection attacks. These attacks are used for everything from data theft to site defacement or distribution of malware. CSP provides a set of standard HTTP headers that allow website owners to declare approved sources of content that browsers should be allowed to load on that page — covered types are JavaScript, CSS, HTML frames, fonts, images and embeddable objects such as Java applets, ActiveX, audio and video files.

* URL: https://localhost/
  * Node Name: `https://localhost/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/*%3Fadd-to-cart
  * Node Name: `https://localhost/* (add-to-cart)`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-content/uploads/wc-logs/
  * Node Name: `https://localhost/wp-content/uploads/wc-logs/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-content/uploads/woocommerce_transient_files/
  * Node Name: `https://localhost/wp-content/uploads/woocommerce_transient_files/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-content/uploads/woocommerce_uploads/
  * Node Name: `https://localhost/wp-content/uploads/woocommerce_uploads/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``

Instances: Systemic


### Solution

Ensure that your web server, application server, load balancer, etc. is configured to set the Content-Security-Policy header.

### Reference


* [ https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CSP ](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CSP)
* [ https://cheatsheetseries.owasp.org/cheatsheets/Content_Security_Policy_Cheat_Sheet.html ](https://cheatsheetseries.owasp.org/cheatsheets/Content_Security_Policy_Cheat_Sheet.html)
* [ https://www.w3.org/TR/CSP/ ](https://www.w3.org/TR/CSP/)
* [ https://w3c.github.io/webappsec-csp/ ](https://w3c.github.io/webappsec-csp/)
* [ https://web.dev/articles/csp ](https://web.dev/articles/csp)
* [ https://caniuse.com/#feat=contentsecuritypolicy ](https://caniuse.com/#feat=contentsecuritypolicy)
* [ https://content-security-policy.com/ ](https://content-security-policy.com/)


#### CWE Id: [ 693 ](https://cwe.mitre.org/data/definitions/693.html)


#### WASC Id: 15

#### Source ID: 3

### [ Missing Anti-clickjacking Header ](https://www.zaproxy.org/docs/alerts/10020/)



##### Medium (Medium)

### Description

The response does not protect against 'ClickJacking' attacks. It should include either Content-Security-Policy with 'frame-ancestors' directive or X-Frame-Options.

* URL: https://localhost/
  * Node Name: `https://localhost/`
  * Method: `GET`
  * Parameter: `x-frame-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/o-nas/
  * Node Name: `https://localhost/o-nas/`
  * Method: `GET`
  * Parameter: `x-frame-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/oferta/
  * Node Name: `https://localhost/oferta/`
  * Method: `GET`
  * Parameter: `x-frame-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/oferta/rehabilitacja-pooperacyjna/
  * Node Name: `https://localhost/oferta/rehabilitacja-pooperacyjna/`
  * Method: `GET`
  * Parameter: `x-frame-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/oferta/terapia-manualna/
  * Node Name: `https://localhost/oferta/terapia-manualna/`
  * Method: `GET`
  * Parameter: `x-frame-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``

Instances: Systemic


### Solution

Modern Web browsers support the Content-Security-Policy and X-Frame-Options HTTP headers. Ensure one of them is set on all web pages returned by your site/app.
If you expect the page to be framed only by pages on your server (e.g. it's part of a FRAMESET) then you'll want to use SAMEORIGIN, otherwise if you never expect the page to be framed, you should use DENY. Alternatively consider implementing Content Security Policy's "frame-ancestors" directive.

### Reference


* [ https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/X-Frame-Options ](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/X-Frame-Options)


#### CWE Id: [ 1021 ](https://cwe.mitre.org/data/definitions/1021.html)


#### WASC Id: 15

#### Source ID: 3

### [ Cookie No HttpOnly Flag ](https://www.zaproxy.org/docs/alerts/10010/)



##### Low (Medium)

### Description

A cookie has been set without the HttpOnly flag, which means that the cookie can be accessed by JavaScript. If a malicious script can be run on this page then the cookie will be accessible and can be transmitted to another site. If this is a session cookie then session hijacking may be possible.

* URL: https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/%3Fadd-to-cart=46&quantity=1
  * Node Name: `https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_items_in_cart`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_items_in_cart`
  * Other Info: ``
* URL: https://localhost/regulamin-sklepu/
  * Node Name: `https://localhost/regulamin-sklepu/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``
* URL: https://localhost/wp-comments-post.php
  * Node Name: `https://localhost/wp-comments-post.php ()(author,comment,comment_parent,comment_post_ID,email,rating,submit,wp-comment-cookies-consent)`
  * Method: `POST`
  * Parameter: `comment_author_812ec203ee00103a80d847d7c3d0ace6`
  * Attack: ``
  * Evidence: `Set-Cookie: comment_author_812ec203ee00103a80d847d7c3d0ace6`
  * Other Info: ``

Instances: Systemic


### Solution

Ensure that the HttpOnly flag is set for all cookies.

### Reference


* [ https://owasp.org/www-community/HttpOnly ](https://owasp.org/www-community/HttpOnly)


#### CWE Id: [ 1004 ](https://cwe.mitre.org/data/definitions/1004.html)


#### WASC Id: 13

#### Source ID: 3

### [ Cookie Without Secure Flag ](https://www.zaproxy.org/docs/alerts/10011/)



##### Low (Medium)

### Description

A cookie has been set without the secure flag, which means that the cookie can be accessed via unencrypted connections.

* URL: https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/%3Fadd-to-cart=46&quantity=1
  * Node Name: `https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_items_in_cart`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_items_in_cart`
  * Other Info: ``
* URL: https://localhost/regulamin-sklepu/
  * Node Name: `https://localhost/regulamin-sklepu/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``

Instances: Systemic


### Solution

Whenever a cookie contains sensitive information or is a session token, then it should always be passed using an encrypted channel. Ensure that the secure flag is set for cookies containing such sensitive information.

### Reference


* [ https://owasp.org/www-project-web-security-testing-guide/v41/4-Web_Application_Security_Testing/06-Session_Management_Testing/02-Testing_for_Cookies_Attributes.html ](https://owasp.org/www-project-web-security-testing-guide/v41/4-Web_Application_Security_Testing/06-Session_Management_Testing/02-Testing_for_Cookies_Attributes.html)


#### CWE Id: [ 614 ](https://cwe.mitre.org/data/definitions/614.html)


#### WASC Id: 13

#### Source ID: 3

### [ Cookie without SameSite Attribute ](https://www.zaproxy.org/docs/alerts/10054/)



##### Low (Medium)

### Description

A cookie has been set without the SameSite attribute, which means that the cookie can be sent as a result of a 'cross-site' request. The SameSite attribute is an effective counter measure to cross-site request forgery, cross-site script inclusion, and timing attacks.

* URL: https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/%3Fadd-to-cart=46&quantity=1
  * Node Name: `https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_items_in_cart`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_items_in_cart`
  * Other Info: ``
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `wp_woocommerce_session_812ec203ee00103a80d847d7c3d0ace6`
  * Attack: ``
  * Evidence: `Set-Cookie: wp_woocommerce_session_812ec203ee00103a80d847d7c3d0ace6`
  * Other Info: ``
* URL: https://localhost/regulamin-sklepu/
  * Node Name: `https://localhost/regulamin-sklepu/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `Set-Cookie: woocommerce_cart_hash`
  * Other Info: ``

Instances: Systemic


### Solution

Ensure that the SameSite attribute is set to either 'lax' or ideally 'strict' for all cookies.

### Reference


* [ https://datatracker.ietf.org/doc/html/draft-ietf-httpbis-cookie-same-site ](https://datatracker.ietf.org/doc/html/draft-ietf-httpbis-cookie-same-site)


#### CWE Id: [ 1275 ](https://cwe.mitre.org/data/definitions/1275.html)


#### WASC Id: 13

#### Source ID: 3

### [ In Page Banner Information Leak ](https://www.zaproxy.org/docs/alerts/10009/)



##### Low (High)

### Description

The server returned a version banner string in the response content. Such information leaks may allow attackers to further target specific issues impacting the product and version in use.

* URL: https://localhost/wp-content/uploads/wc-logs/
  * Node Name: `https://localhost/wp-content/uploads/wc-logs/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58`
  * Other Info: `There is a chance that the highlight in the finding is on a value in the headers, versus the actual matched string in the response body.`
* URL: https://localhost/wp-content/uploads/woocommerce_uploads/
  * Node Name: `https://localhost/wp-content/uploads/woocommerce_uploads/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58`
  * Other Info: `There is a chance that the highlight in the finding is on a value in the headers, versus the actual matched string in the response body.`
* URL: https://localhost/xmlrpc.php%3Frsd
  * Node Name: `https://localhost/xmlrpc.php (rsd)`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58`
  * Other Info: `There is a chance that the highlight in the finding is on a value in the headers, versus the actual matched string in the response body.`


Instances: 3

### Solution

Configure the server to prevent such information leaks. For example:
Under Tomcat this is done via the "server" directive and implementation of custom error pages.
Under Apache this is done via the "ServerSignature" and "ServerTokens" directives.

### Reference


* [ https://owasp.org/www-project-web-security-testing-guide/v41/4-Web_Application_Security_Testing/08-Testing_for_Error_Handling/ ](https://owasp.org/www-project-web-security-testing-guide/v41/4-Web_Application_Security_Testing/08-Testing_for_Error_Handling/)


#### CWE Id: [ 497 ](https://cwe.mitre.org/data/definitions/497.html)


#### WASC Id: 13

#### Source ID: 3

### [ Server Leaks Version Information via "Server" HTTP Response Header Field ](https://www.zaproxy.org/docs/alerts/10036/)



##### Low (High)

### Description

The web/application server is leaking version information via the "Server" HTTP response header. Access to such information may facilitate attackers identifying other vulnerabilities your web/application server is subject to.

* URL: https://localhost/
  * Node Name: `https://localhost/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58 (Ubuntu)`
  * Other Info: ``
* URL: https://localhost/robots.txt
  * Node Name: `https://localhost/robots.txt`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58 (Ubuntu)`
  * Other Info: ``
* URL: https://localhost/sitemap.xml
  * Node Name: `https://localhost/sitemap.xml`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58 (Ubuntu)`
  * Other Info: ``
* URL: https://localhost/wp-content/uploads/wc-logs/
  * Node Name: `https://localhost/wp-content/uploads/wc-logs/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58 (Ubuntu)`
  * Other Info: ``
* URL: https://localhost/wp-content/uploads/woocommerce_uploads/
  * Node Name: `https://localhost/wp-content/uploads/woocommerce_uploads/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `Apache/2.4.58 (Ubuntu)`
  * Other Info: ``

Instances: Systemic


### Solution

Ensure that your web server, application server, load balancer, etc. is configured to suppress the "Server" header or provide generic details.

### Reference


* [ https://httpd.apache.org/docs/current/mod/core.html#servertokens ](https://httpd.apache.org/docs/current/mod/core.html#servertokens)
* [ https://learn.microsoft.com/en-us/previous-versions/msp-n-p/ff648552(v=pandp.10) ](https://learn.microsoft.com/en-us/previous-versions/msp-n-p/ff648552(v=pandp.10))
* [ https://www.troyhunt.com/shhh-dont-let-your-response-headers/ ](https://www.troyhunt.com/shhh-dont-let-your-response-headers/)


#### CWE Id: [ 497 ](https://cwe.mitre.org/data/definitions/497.html)


#### WASC Id: 13

#### Source ID: 3

### [ Strict-Transport-Security Header Not Set ](https://www.zaproxy.org/docs/alerts/10035/)



##### Low (High)

### Description

HTTP Strict Transport Security (HSTS) is a web security policy mechanism whereby a web server declares that complying user agents (such as a web browser) are to interact with it using only secure HTTPS connections (i.e. HTTP layered over TLS/SSL). HSTS is an IETF standards track protocol and is specified in RFC 6797.

* URL: https://localhost/
  * Node Name: `https://localhost/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/robots.txt
  * Node Name: `https://localhost/robots.txt`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-content/uploads/wc-logs/
  * Node Name: `https://localhost/wp-content/uploads/wc-logs/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-content/uploads/woocommerce_uploads/
  * Node Name: `https://localhost/wp-content/uploads/woocommerce_uploads/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-sitemap.xml
  * Node Name: `https://localhost/wp-sitemap.xml`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: ``

Instances: Systemic


### Solution

Ensure that your web server, application server, load balancer, etc. is configured to enforce Strict-Transport-Security.

### Reference


* [ https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Strict_Transport_Security_Cheat_Sheet.html ](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Strict_Transport_Security_Cheat_Sheet.html)
* [ https://owasp.org/www-community/Security_Headers ](https://owasp.org/www-community/Security_Headers)
* [ https://en.wikipedia.org/wiki/HTTP_Strict_Transport_Security ](https://en.wikipedia.org/wiki/HTTP_Strict_Transport_Security)
* [ https://caniuse.com/stricttransportsecurity ](https://caniuse.com/stricttransportsecurity)
* [ https://datatracker.ietf.org/doc/html/rfc6797 ](https://datatracker.ietf.org/doc/html/rfc6797)


#### CWE Id: [ 319 ](https://cwe.mitre.org/data/definitions/319.html)


#### WASC Id: 15

#### Source ID: 3

### [ Timestamp Disclosure - Unix ](https://www.zaproxy.org/docs/alerts/10096/)



##### Low (Low)

### Description

A timestamp was disclosed by the application/web server. - Unix

* URL: https://localhost/
  * Node Name: `https://localhost/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `1538461538`
  * Other Info: `1538461538, which evaluates to: 2018-10-02 08:25:38.`
* URL: https://localhost/*%3F*add-to-cart
  * Node Name: `https://localhost/* (*add-to-cart)`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `1538461538`
  * Other Info: `1538461538, which evaluates to: 2018-10-02 08:25:38.`
* URL: https://localhost/*%3Fadd-to-cart
  * Node Name: `https://localhost/* (add-to-cart)`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `1538461538`
  * Other Info: `1538461538, which evaluates to: 2018-10-02 08:25:38.`
* URL: https://localhost/o-nas/
  * Node Name: `https://localhost/o-nas/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `1538461538`
  * Other Info: `1538461538, which evaluates to: 2018-10-02 08:25:38.`
* URL: https://localhost/wp-content/uploads/woocommerce_transient_files/
  * Node Name: `https://localhost/wp-content/uploads/woocommerce_transient_files/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `1538461538`
  * Other Info: `1538461538, which evaluates to: 2018-10-02 08:25:38.`

Instances: Systemic


### Solution

Manually confirm that the timestamp data is not sensitive, and that the data cannot be aggregated to disclose exploitable patterns.

### Reference


* [ https://cwe.mitre.org/data/definitions/200.html ](https://cwe.mitre.org/data/definitions/200.html)


#### CWE Id: [ 497 ](https://cwe.mitre.org/data/definitions/497.html)


#### WASC Id: 13

#### Source ID: 3

### [ X-Content-Type-Options Header Missing ](https://www.zaproxy.org/docs/alerts/10021/)



##### Low (Medium)

### Description

The Anti-MIME-Sniffing header X-Content-Type-Options was not set to 'nosniff'. This allows older versions of Internet Explorer and Chrome to perform MIME-sniffing on the response body, potentially causing the response body to be interpreted and displayed as a content type other than the declared content type. Current (early 2014) and legacy versions of Firefox will use the declared content type (if one is set), rather than performing MIME-sniffing.

* URL: https://localhost/
  * Node Name: `https://localhost/`
  * Method: `GET`
  * Parameter: `x-content-type-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: `This issue still applies to error type pages (401, 403, 500, etc.) as those pages are often still affected by injection issues, in which case there is still concern for browsers sniffing pages away from their actual content type.
At "High" threshold this scan rule will not alert on client or server error responses.`
* URL: https://localhost/robots.txt
  * Node Name: `https://localhost/robots.txt`
  * Method: `GET`
  * Parameter: `x-content-type-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: `This issue still applies to error type pages (401, 403, 500, etc.) as those pages are often still affected by injection issues, in which case there is still concern for browsers sniffing pages away from their actual content type.
At "High" threshold this scan rule will not alert on client or server error responses.`
* URL: https://localhost/wp-sitemap-posts-post-1.xml
  * Node Name: `https://localhost/wp-sitemap-posts-post-1.xml`
  * Method: `GET`
  * Parameter: `x-content-type-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: `This issue still applies to error type pages (401, 403, 500, etc.) as those pages are often still affected by injection issues, in which case there is still concern for browsers sniffing pages away from their actual content type.
At "High" threshold this scan rule will not alert on client or server error responses.`
* URL: https://localhost/wp-sitemap-posts-product-1.xml
  * Node Name: `https://localhost/wp-sitemap-posts-product-1.xml`
  * Method: `GET`
  * Parameter: `x-content-type-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: `This issue still applies to error type pages (401, 403, 500, etc.) as those pages are often still affected by injection issues, in which case there is still concern for browsers sniffing pages away from their actual content type.
At "High" threshold this scan rule will not alert on client or server error responses.`
* URL: https://localhost/wp-sitemap.xml
  * Node Name: `https://localhost/wp-sitemap.xml`
  * Method: `GET`
  * Parameter: `x-content-type-options`
  * Attack: ``
  * Evidence: ``
  * Other Info: `This issue still applies to error type pages (401, 403, 500, etc.) as those pages are often still affected by injection issues, in which case there is still concern for browsers sniffing pages away from their actual content type.
At "High" threshold this scan rule will not alert on client or server error responses.`

Instances: Systemic


### Solution

Ensure that the application/web server sets the Content-Type header appropriately, and that it sets the X-Content-Type-Options header to 'nosniff' for all web pages.
If possible, ensure that the end user uses a standards-compliant and modern web browser that does not perform MIME-sniffing at all, or that can be directed by the web application/web server to not perform MIME-sniffing.

### Reference


* [ https://learn.microsoft.com/en-us/previous-versions/windows/internet-explorer/ie-developer/compatibility/gg622941(v=vs.85) ](https://learn.microsoft.com/en-us/previous-versions/windows/internet-explorer/ie-developer/compatibility/gg622941(v=vs.85))
* [ https://owasp.org/www-community/Security_Headers ](https://owasp.org/www-community/Security_Headers)


#### CWE Id: [ 693 ](https://cwe.mitre.org/data/definitions/693.html)


#### WASC Id: 15

#### Source ID: 3

### [ Authentication Request Identified ](https://www.zaproxy.org/docs/alerts/10111/)



##### Informational (Low)

### Description

The given request has been identified as an authentication request. The 'Other Info' field contains a set of key=value lines which identify any relevant fields. If the request is in a context which has an Authentication Method set to "Auto-Detect" then this rule will change the authentication to match the request identified.

* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `login`
  * Attack: ``
  * Evidence: `password`
  * Other Info: `userParam=login
userValue=Log in
passwordParam=password
referer=https://localhost/moje-konto/`
* URL: https://localhost/moje-konto/lost-password/
  * Node Name: `https://localhost/moje-konto/lost-password/ ()(_wp_http_referer,user_login,wc_reset_password,woocommerce-lost-password-nonce)`
  * Method: `POST`
  * Parameter: `user_login`
  * Attack: ``
  * Evidence: `wc_reset_password`
  * Other Info: `userParam=user_login
userValue=ZAP
passwordParam=wc_reset_password
referer=https://localhost/moje-konto/lost-password/`


Instances: 2

### Solution

This is an informational alert rather than a vulnerability and so there is nothing to fix.

### Reference


* [ https://www.zaproxy.org/docs/desktop/addons/authentication-helper/auth-req-id/ ](https://www.zaproxy.org/docs/desktop/addons/authentication-helper/auth-req-id/)



#### Source ID: 3

### [ Charset Mismatch ](https://www.zaproxy.org/docs/alerts/90011/)



##### Informational (Low)

### Description

This check identifies responses where the HTTP Content-Type header declares a charset different from the charset defined by the body of the HTML or XML. When there's a charset mismatch between the HTTP header and content body Web browsers can be forced into an undesirable content-sniffing mode to determine the content's correct character set.

An attacker could manipulate content on the page to be interpreted in an encoding of their choice. For example, if an attacker can control content at the beginning of the page, they could inject script using UTF-7 encoded text and manipulate some browsers into interpreting that text.

* URL: https://localhost/wp-json/oembed/1.0/embed%3Fformat=xml&url=https%253A%252F%252Flocalhost%252F
  * Node Name: `https://localhost/wp-json/oembed/1.0/embed (format,url)`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: ``
  * Other Info: `There was a charset mismatch between the HTTP Header and the XML encoding declaration: [UTF-8] and [null] do not match.`


Instances: 1

### Solution

Force UTF-8 for all text content in both the HTTP header and meta tags in HTML or encoding declarations in XML.

### Reference


* [ https://code.google.com/archive/p/browsersec/wikis/Part2.wiki#Character_set_handling_and_detection ](https://code.google.com/archive/p/browsersec/wikis/Part2.wiki#Character_set_handling_and_detection)


#### CWE Id: [ 436 ](https://cwe.mitre.org/data/definitions/436.html)


#### WASC Id: 15

#### Source ID: 3

### [ Cookie Poisoning ](https://www.zaproxy.org/docs/alerts/10029/)



##### Informational (Low)

### Description

This check looks at user-supplied input in query string parameters and POST data to identify where cookie parameters might be controlled. This is called a cookie poisoning attack, and becomes exploitable when an attacker can manipulate the cookie in various ways. In some cases this will not be exploitable, however, allowing URL parameters to set cookie values is generally considered a bug.

* URL: https://localhost/wp-comments-post.php
  * Node Name: `https://localhost/wp-comments-post.php ()(author,comment,comment_parent,comment_post_ID,email,rating,submit,wp-comment-cookies-consent)`
  * Method: `POST`
  * Parameter: `author`
  * Attack: ``
  * Evidence: ``
  * Other Info: `An attacker may be able to poison cookie values through POST parameters. To test if this is a more serious issue, you should try resending that request as a GET, with the POST parameter included as a query string parameter. For example: https://nottrusted.com/page?value=maliciousInput.

This was identified at:

https://localhost/wp-comments-post.php

User-input was found in the following cookie:
comment_author_812ec203ee00103a80d847d7c3d0ace6=ZAP; expires=Sun, 19 Dec 2027 09:11:58 GMT; Max-Age=31536000; path=/; secure

The user input was:
author=ZAP`
* URL: https://localhost/wp-comments-post.php
  * Node Name: `https://localhost/wp-comments-post.php ()(author,comment,comment_parent,comment_post_ID,email,rating,submit,wp-comment-cookies-consent)`
  * Method: `POST`
  * Parameter: `email`
  * Attack: ``
  * Evidence: ``
  * Other Info: `An attacker may be able to poison cookie values through POST parameters. To test if this is a more serious issue, you should try resending that request as a GET, with the POST parameter included as a query string parameter. For example: https://nottrusted.com/page?value=maliciousInput.

This was identified at:

https://localhost/wp-comments-post.php

User-input was found in the following cookie:
comment_author_email_812ec203ee00103a80d847d7c3d0ace6=zaproxy@example.com; expires=Sun, 19 Dec 2027 09:11:58 GMT; Max-Age=31536000; path=/; secure

The user input was:
email=zaproxy@example.com`


Instances: 2

### Solution

Do not allow user input to control cookie names and values. If some query string parameters must be set in cookie values, be sure to filter out semicolon's that can serve as name/value pair delimiters.

### Reference


* [ https://en.wikipedia.org/wiki/HTTP_cookie ](https://en.wikipedia.org/wiki/HTTP_cookie)
* [ https://cwe.mitre.org/data/definitions/565.html ](https://cwe.mitre.org/data/definitions/565.html)


#### CWE Id: [ 565 ](https://cwe.mitre.org/data/definitions/565.html)


#### WASC Id: 20

#### Source ID: 3

### [ Information Disclosure - Suspicious Comments ](https://www.zaproxy.org/docs/alerts/10027/)



##### Informational (Medium)

### Description

The response appears to contain suspicious comments which may help an attacker.

* URL: https://localhost/wp-content/plugins/woocommerce/assets/js/jquery-blockui/jquery.blockUI.min.js%3Fver=2.7.0-wc.11.4.1
  * Node Name: `https://localhost/wp-content/plugins/woocommerce/assets/js/jquery-blockui/jquery.blockUI.min.js (ver)`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `ires jQuery v1.7 or later
 *
 * Examples at: `
  * Other Info: `The following pattern was used: \bLATER\b and was detected in likely comment: "/*!
 * jQuery blockUI plugin
 * Version 2.70.0-2014.11.23
 * Requires jQuery v1.7 or later
 *
 * Examples at: http://malsup.com/", see evidence field for the suspicious comment/snippet.`


Instances: 1

### Solution

Remove all comments that return information that may help an attacker and fix any underlying problems they refer to.

### Reference



#### CWE Id: [ 615 ](https://cwe.mitre.org/data/definitions/615.html)


#### WASC Id: 13

#### Source ID: 3

### [ Modern Web Application ](https://www.zaproxy.org/docs/alerts/10109/)



##### Informational (Medium)

### Description

The application appears to be a modern web application. If you need to explore it automatically then the Client Spider may well be more effective than the standard one.

* URL: https://localhost/
  * Node Name: `https://localhost/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<a href="https://localhost" target="_self" rel="home" aria-current="page">Ruch i Zdrowie</a>`
  * Other Info: `Links have been found with a target of '_self' - this is often used by modern frameworks to force a full page reload.`
* URL: https://localhost/*%3F*add-to-cart
  * Node Name: `https://localhost/* (*add-to-cart)`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<a href="https://localhost" target="_self" rel="home">Ruch i Zdrowie</a>`
  * Other Info: `Links have been found with a target of '_self' - this is often used by modern frameworks to force a full page reload.`
* URL: https://localhost/*%3Fadd-to-cart
  * Node Name: `https://localhost/* (add-to-cart)`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<a href="https://localhost" target="_self" rel="home">Ruch i Zdrowie</a>`
  * Other Info: `Links have been found with a target of '_self' - this is often used by modern frameworks to force a full page reload.`
* URL: https://localhost/o-nas/
  * Node Name: `https://localhost/o-nas/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<a href="https://localhost" target="_self" rel="home">Ruch i Zdrowie</a>`
  * Other Info: `Links have been found with a target of '_self' - this is often used by modern frameworks to force a full page reload.`
* URL: https://localhost/wp-content/uploads/woocommerce_transient_files/
  * Node Name: `https://localhost/wp-content/uploads/woocommerce_transient_files/`
  * Method: `GET`
  * Parameter: ``
  * Attack: ``
  * Evidence: `<a href="https://localhost" target="_self" rel="home">Ruch i Zdrowie</a>`
  * Other Info: `Links have been found with a target of '_self' - this is often used by modern frameworks to force a full page reload.`

Instances: Systemic


### Solution

This is an informational alert and so no changes are required.

### Reference




#### Source ID: 3

### [ Re-examine Cache-control Directives ](https://www.zaproxy.org/docs/alerts/10015/)



##### Informational (Low)

### Description

The cache-control header has not been set properly or is missing, allowing the browser and proxies to cache content. For static assets like css, js, or image files this might be intended, however, the resources should be reviewed to ensure that no sensitive content will be cached.

* URL: https://localhost/
  * Node Name: `https://localhost/`
  * Method: `GET`
  * Parameter: `cache-control`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/robots.txt
  * Node Name: `https://localhost/robots.txt`
  * Method: `GET`
  * Parameter: `cache-control`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-sitemap-posts-post-1.xml
  * Node Name: `https://localhost/wp-sitemap-posts-post-1.xml`
  * Method: `GET`
  * Parameter: `cache-control`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-sitemap-posts-product-1.xml
  * Node Name: `https://localhost/wp-sitemap-posts-product-1.xml`
  * Method: `GET`
  * Parameter: `cache-control`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``
* URL: https://localhost/wp-sitemap.xml
  * Node Name: `https://localhost/wp-sitemap.xml`
  * Method: `GET`
  * Parameter: `cache-control`
  * Attack: ``
  * Evidence: ``
  * Other Info: ``

Instances: Systemic


### Solution

For secure content, ensure the cache-control HTTP header is set with "no-cache, no-store, must-revalidate". If an asset should be cached consider setting the directives "public, max-age, immutable".

### Reference


* [ https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html#web-content-caching ](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html#web-content-caching)
* [ https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Cache-Control ](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Cache-Control)
* [ https://grayduck.mn/2021/09/13/cache-control-recommendations/ ](https://grayduck.mn/2021/09/13/cache-control-recommendations/)


#### CWE Id: [ 525 ](https://cwe.mitre.org/data/definitions/525.html)


#### WASC Id: 13

#### Source ID: 3

### [ Session Management Response Identified ](https://www.zaproxy.org/docs/alerts/10112/)



##### Informational (Medium)

### Description

The given response has been identified as containing a session management token. The 'Other Info' field contains a set of header tokens that can be used in the Header Based Session Management Method. If the request is in a context which has a Session Management Method set to "Auto-Detect" then this rule will change the session management to use the tokens identified.

* URL: https://localhost/category/aktualnosci-gabinetu/feed/
  * Node Name: `https://localhost/category/aktualnosci-gabinetu/feed/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/koszyk/%3Fadd-to-cart=46
  * Node Name: `https://localhost/koszyk/ (add-to-cart)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/polityka-prywatnosci/embed/
  * Node Name: `https://localhost/polityka-prywatnosci/embed/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/prawo-odstapienia-od-umowy/embed/
  * Node Name: `https://localhost/prawo-odstapienia-od-umowy/embed/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/%3Fadd-to-cart=50&quantity=1
  * Node Name: `https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/%3Fadd-to-cart=46&quantity=1
  * Node Name: `https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/embed/
  * Node Name: `https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/embed/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash
cookie:wp_woocommerce_session_812ec203ee00103a80d847d7c3d0ace6`
* URL: https://localhost/regulamin-sklepu/
  * Node Name: `https://localhost/regulamin-sklepu/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/regulamin-sklepu/embed/
  * Node Name: `https://localhost/regulamin-sklepu/embed/`
  * Method: `GET`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,email,register,woocommerce-register-nonce)`
  * Method: `POST`
  * Parameter: `wordpress_sec_812ec203ee00103a80d847d7c3d0ace6`
  * Attack: ``
  * Evidence: `wordpress_sec_812ec203ee00103a80d847d7c3d0ace6`
  * Other Info: `cookie:wordpress_sec_812ec203ee00103a80d847d7c3d0ace6
cookie:wp_woocommerce_session_812ec203ee00103a80d847d7c3d0ace6
cookie:wordpress_logged_in_812ec203ee00103a80d847d7c3d0ace6`
* URL: https://localhost/produkt/kolnierz-ortopedyczny-miekki/
  * Node Name: `https://localhost/produkt/kolnierz-ortopedyczny-miekki/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/mata-do-cwiczen-180-x-60-cm/
  * Node Name: `https://localhost/produkt/mata-do-cwiczen-180-x-60-cm/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/pilka-do-masazu-z-kolcami-8-cm/
  * Node Name: `https://localhost/produkt/pilka-do-masazu-z-kolcami-8-cm/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/
  * Node Name: `https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/
  * Node Name: `https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/walek-do-automasazu-roller-33-cm/
  * Node Name: `https://localhost/produkt/walek-do-automasazu-roller-33-cm/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `woocommerce_cart_hash`
  * Attack: ``
  * Evidence: `woocommerce_cart_hash`
  * Other Info: `cookie:woocommerce_cart_hash`
* URL: https://localhost/wp-comments-post.php
  * Node Name: `https://localhost/wp-comments-post.php ()(author,comment,comment_parent,comment_post_ID,email,rating,submit,wp-comment-cookies-consent)`
  * Method: `POST`
  * Parameter: `comment_author_email_812ec203ee00103a80d847d7c3d0ace6`
  * Attack: ``
  * Evidence: `comment_author_email_812ec203ee00103a80d847d7c3d0ace6`
  * Other Info: `cookie:comment_author_email_812ec203ee00103a80d847d7c3d0ace6`


Instances: 19

### Solution

This is an informational alert rather than a vulnerability and so there is nothing to fix.

### Reference


* [ https://www.zaproxy.org/docs/desktop/addons/authentication-helper/session-mgmt-id/ ](https://www.zaproxy.org/docs/desktop/addons/authentication-helper/session-mgmt-id/)



#### Source ID: 3

### [ User Controllable HTML Element Attribute (Potential XSS) ](https://www.zaproxy.org/docs/alerts/10031/)



##### Informational (Low)

### Description

This check looks at user-supplied input in query string parameters and POST data to identify where certain HTML attribute values might be controlled. This provides hot-spot detection for XSS (cross-site scripting) that will require further review by a security analyst to determine exploitability.

* URL: https://localhost/kategoria-produktu/ksiazki/%3Forderby=menu_order
  * Node Name: `https://localhost/kategoria-produktu/ksiazki/ (orderby)`
  * Method: `GET`
  * Parameter: `orderby`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kategoria-produktu/ksiazki/?orderby=menu_order

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
orderby=menu_order

The user-controlled value was:
https://localhost/kategoria-produktu/ksiazki/?orderby=menu_order`
* URL: https://localhost/kategoria-produktu/wyroby-medyczne/%3Forderby=menu_order
  * Node Name: `https://localhost/kategoria-produktu/wyroby-medyczne/ (orderby)`
  * Method: `GET`
  * Parameter: `orderby`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kategoria-produktu/wyroby-medyczne/?orderby=menu_order

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
orderby=menu_order

The user-controlled value was:
https://localhost/kategoria-produktu/wyroby-medyczne/?orderby=menu_order`
* URL: https://localhost/koszyk/%3Fadd-to-cart=48
  * Node Name: `https://localhost/koszyk/ (add-to-cart)`
  * Method: `GET`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/koszyk/?add-to-cart=48

appears to include user input in:
a(n) [a] tag [data-product_id] attribute

The user input found was:
add-to-cart=48

The user-controlled value was:
48`
* URL: https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/%3Fadd-to-cart=50&quantity=1
  * Node Name: `https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/?add-to-cart=50&quantity=1

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=50

The user-controlled value was:
50`
* URL: https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/%3Fadd-to-cart=46&quantity=1
  * Node Name: `https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/?add-to-cart=46&quantity=1

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=46

The user-controlled value was:
46`
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/%3Fadd-to-cart=48&quantity=1
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ (add-to-cart,quantity)`
  * Method: `GET`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/?add-to-cart=48&quantity=1

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=48

The user-controlled value was:
48`
* URL: https://localhost/sklep/%3Forderby=menu_order
  * Node Name: `https://localhost/sklep/ (orderby)`
  * Method: `GET`
  * Parameter: `orderby`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/sklep/?orderby=menu_order

appears to include user input in:
a(n) [option] tag [value] attribute

The user input found was:
orderby=menu_order

The user-controlled value was:
menu_order`
* URL: https://localhost/kontakt/
  * Node Name: `https://localhost/kontakt/ ()(_wpcf7,_wpcf7_container_post,_wpcf7_locale,_wpcf7_posted_data_hash,_wpcf7_unit_tag,_wpcf7_version,your-email,your-message,your-name,zgoda-rodo)`
  * Method: `POST`
  * Parameter: `_wpcf7`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kontakt/

appears to include user input in:
a(n) [div] tag [data-wpcf7-id] attribute

The user input found was:
_wpcf7=11

The user-controlled value was:
11`
* URL: https://localhost/kontakt/
  * Node Name: `https://localhost/kontakt/ ()(_wpcf7,_wpcf7_container_post,_wpcf7_locale,_wpcf7_posted_data_hash,_wpcf7_unit_tag,_wpcf7_version,your-email,your-message,your-name,zgoda-rodo)`
  * Method: `POST`
  * Parameter: `_wpcf7_container_post`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kontakt/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
_wpcf7_container_post=18

The user-controlled value was:
18`
* URL: https://localhost/kontakt/
  * Node Name: `https://localhost/kontakt/ ()(_wpcf7,_wpcf7_container_post,_wpcf7_locale,_wpcf7_posted_data_hash,_wpcf7_unit_tag,_wpcf7_version,your-email,your-message,your-name,zgoda-rodo)`
  * Method: `POST`
  * Parameter: `_wpcf7_locale`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kontakt/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
_wpcf7_locale=en_US

The user-controlled value was:
en_us`
* URL: https://localhost/kontakt/
  * Node Name: `https://localhost/kontakt/ ()(_wpcf7,_wpcf7_container_post,_wpcf7_locale,_wpcf7_posted_data_hash,_wpcf7_unit_tag,_wpcf7_version,your-email,your-message,your-name,zgoda-rodo)`
  * Method: `POST`
  * Parameter: `_wpcf7_unit_tag`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kontakt/

appears to include user input in:
a(n) [div] tag [id] attribute

The user input found was:
_wpcf7_unit_tag=wpcf7-f11-p18-o1

The user-controlled value was:
wpcf7-f11-p18-o1`
* URL: https://localhost/kontakt/
  * Node Name: `https://localhost/kontakt/ ()(_wpcf7,_wpcf7_container_post,_wpcf7_locale,_wpcf7_posted_data_hash,_wpcf7_unit_tag,_wpcf7_version,your-email,your-message,your-name,zgoda-rodo)`
  * Method: `POST`
  * Parameter: `_wpcf7_version`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kontakt/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
_wpcf7_version=6.2.6

The user-controlled value was:
6.2.6`
* URL: https://localhost/kontakt/
  * Node Name: `https://localhost/kontakt/ ()(_wpcf7,_wpcf7_container_post,_wpcf7_locale,_wpcf7_posted_data_hash,_wpcf7_unit_tag,_wpcf7_version,your-email,your-message,your-name,zgoda-rodo)`
  * Method: `POST`
  * Parameter: `your-email`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kontakt/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
your-email=foo-bar@example.com

The user-controlled value was:
foo-bar@example.com`
* URL: https://localhost/kontakt/
  * Node Name: `https://localhost/kontakt/ ()(_wpcf7,_wpcf7_container_post,_wpcf7_locale,_wpcf7_posted_data_hash,_wpcf7_unit_tag,_wpcf7_version,your-email,your-message,your-name,zgoda-rodo)`
  * Method: `POST`
  * Parameter: `your-name`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/kontakt/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
your-name=ZAP

The user-controlled value was:
zap`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,email,register,woocommerce-register-nonce)`
  * Method: `POST`
  * Parameter: `_wp_http_referer`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
_wp_http_referer=/moje-konto/

The user-controlled value was:
/moje-konto/`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,email,register,woocommerce-register-nonce)`
  * Method: `POST`
  * Parameter: `email`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
email=zaproxy@example.com

The user-controlled value was:
zaproxy@example.com`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,email,register,woocommerce-register-nonce)`
  * Method: `POST`
  * Parameter: `register`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [button] tag [name] attribute

The user input found was:
register=Register

The user-controlled value was:
register`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `_wp_http_referer`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
_wp_http_referer=/moje-konto/

The user-controlled value was:
/moje-konto/`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `login`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [button] tag [value] attribute

The user input found was:
login=Log in

The user-controlled value was:
log in`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `password`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
password=ZAP

The user-controlled value was:
zap`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `rememberme`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
rememberme=forever

The user-controlled value was:
forever`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `username`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
username=ZAP

The user-controlled value was:
zap`
* URL: https://localhost/moje-konto/
  * Node Name: `https://localhost/moje-konto/ ()(_wp_http_referer,login,password,rememberme,username,woocommerce-login-nonce)`
  * Method: `POST`
  * Parameter: `woocommerce-login-nonce`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
woocommerce-login-nonce=95e3d00fbc

The user-controlled value was:
95e3d00fbc`
* URL: https://localhost/moje-konto/lost-password/
  * Node Name: `https://localhost/moje-konto/lost-password/ ()(_wp_http_referer,user_login,wc_reset_password,woocommerce-lost-password-nonce)`
  * Method: `POST`
  * Parameter: `_wp_http_referer`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/lost-password/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
_wp_http_referer=/moje-konto/lost-password/

The user-controlled value was:
/moje-konto/lost-password/`
* URL: https://localhost/moje-konto/lost-password/
  * Node Name: `https://localhost/moje-konto/lost-password/ ()(_wp_http_referer,user_login,wc_reset_password,woocommerce-lost-password-nonce)`
  * Method: `POST`
  * Parameter: `wc_reset_password`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/lost-password/

appears to include user input in:
a(n) [svg] tag [aria-hidden] attribute

The user input found was:
wc_reset_password=true

The user-controlled value was:
true`
* URL: https://localhost/moje-konto/lost-password/
  * Node Name: `https://localhost/moje-konto/lost-password/ ()(_wp_http_referer,user_login,wc_reset_password,woocommerce-lost-password-nonce)`
  * Method: `POST`
  * Parameter: `woocommerce-lost-password-nonce`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/moje-konto/lost-password/

appears to include user input in:
a(n) [input] tag [value] attribute

The user input found was:
woocommerce-lost-password-nonce=8868ca8373

The user-controlled value was:
8868ca8373`
* URL: https://localhost/produkt/kolnierz-ortopedyczny-miekki/
  * Node Name: `https://localhost/produkt/kolnierz-ortopedyczny-miekki/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/kolnierz-ortopedyczny-miekki/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=44

The user-controlled value was:
44`
* URL: https://localhost/produkt/mata-do-cwiczen-180-x-60-cm/
  * Node Name: `https://localhost/produkt/mata-do-cwiczen-180-x-60-cm/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/mata-do-cwiczen-180-x-60-cm/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=38

The user-controlled value was:
38`
* URL: https://localhost/produkt/pilka-do-masazu-z-kolcami-8-cm/
  * Node Name: `https://localhost/produkt/pilka-do-masazu-z-kolcami-8-cm/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/pilka-do-masazu-z-kolcami-8-cm/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=40

The user-controlled value was:
40`
* URL: https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/
  * Node Name: `https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/po-operacji-kolana-poradnik-pacjenta-ksiazka/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=50

The user-controlled value was:
50`
* URL: https://localhost/produkt/stabilizator-stawu-kolanowego/
  * Node Name: `https://localhost/produkt/stabilizator-stawu-kolanowego/ ()(add-to-cart,attribute_rozmiar,product_id,quantity,variation_id)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/stabilizator-stawu-kolanowego/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=57

The user-controlled value was:
57`
* URL: https://localhost/produkt/stabilizator-stawu-kolanowego/
  * Node Name: `https://localhost/produkt/stabilizator-stawu-kolanowego/ ()(add-to-cart,attribute_rozmiar,product_id,quantity,variation_id)`
  * Method: `POST`
  * Parameter: `product_id`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/stabilizator-stawu-kolanowego/

appears to include user input in:
a(n) [form] tag [data-product_id] attribute

The user input found was:
product_id=57

The user-controlled value was:
57`
* URL: https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/
  * Node Name: `https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/tasma-do-kinesiotapingu-5-cm-x-5-m/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=46

The user-controlled value was:
46`
* URL: https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/
  * Node Name: `https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/ ()(add-to-cart,attribute_opor,product_id,quantity,variation_id)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=52

The user-controlled value was:
52`
* URL: https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/
  * Node Name: `https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/ ()(add-to-cart,attribute_opor,product_id,quantity,variation_id)`
  * Method: `POST`
  * Parameter: `attribute_opor`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/

appears to include user input in:
a(n) [option] tag [value] attribute

The user input found was:
attribute_opor=Lekki

The user-controlled value was:
lekki`
* URL: https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/
  * Node Name: `https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/ ()(add-to-cart,attribute_opor,product_id,quantity,variation_id)`
  * Method: `POST`
  * Parameter: `product_id`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/tasma-oporowa-zestaw-do-cwiczen/

appears to include user input in:
a(n) [form] tag [data-product_id] attribute

The user input found was:
product_id=52

The user-controlled value was:
52`
* URL: https://localhost/produkt/walek-do-automasazu-roller-33-cm/
  * Node Name: `https://localhost/produkt/walek-do-automasazu-roller-33-cm/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/walek-do-automasazu-roller-33-cm/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=42

The user-controlled value was:
42`
* URL: https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/
  * Node Name: `https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/ ()(add-to-cart,quantity)`
  * Method: `POST`
  * Parameter: `add-to-cart`
  * Attack: ``
  * Evidence: ``
  * Other Info: `User-controlled HTML attribute values were found. Try injecting special characters to see if XSS might be possible. The page at the following URL:

https://localhost/produkt/zdrowy-kregoslup-cwiczenia-na-co-dzien-ksiazka/

appears to include user input in:
a(n) [meta] tag [content] attribute

The user input found was:
add-to-cart=48

The user-controlled value was:
48`


Instances: 38

### Solution

Validate all input and sanitize output it before writing to any HTML attributes.

### Reference


* [ https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html ](https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html)


#### CWE Id: [ 20 ](https://cwe.mitre.org/data/definitions/20.html)


#### WASC Id: 20

#### Source ID: 3


