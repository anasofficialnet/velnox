# Velnox [♅]

## Overview
Velnox is an open-source information-gathering tool designed for authorized security research, penetration testing, and system profiling. It records technical attributes from devices whose users open its web interface, including hardware configuration, software environment, network characteristics, and location data (see below).

> **Geolocation Notice:** Velnox **does collect location data**: it requests the browser's GPS permission (via `navigator.geolocation`) and enriches the visitor's IP with approximate geolocation (city, region, zip, lat/lon, ISP) from ip-api.com. Both are stored server-side in `data.txt`. Visitors can deny the GPS prompt; the IP-based lookup happens regardless of consent.

## Core Functionality
- **Hardware Profiling**: Identifies device model (e.g., smartphone, desktop), CPU core count, and screen resolution
- **Software Environment Analysis**: Retrieves OS version, full user-agent string, and installed components
- **Network Identification**: Captures public IP address, ISP name, and IP-based geolocation (city, region, zip, lat/lon) via ip-api.com
- **GPS Location Capture**: Requests the browser geolocation permission and records latitude/longitude with Google Maps / Google Earth links if granted
- **Browser Fingerprinting**: Records browser name and version

## Use Cases
- Authorized penetration testing
- Legitimate system audits
- Educational demonstrations of client-side data collection
- Research on device/browser fingerprinting

## Installation & Setup
```bash
# Requirements (Debian/Ubuntu-based)
apt-get update && apt-get install -y php unzip wget

# Deployment
cd velnox
chmod +x velnox.sh
./velnox.sh  # Launches embedded PHP server on port 8080 by default
```

## Operation
1. **Launch** the tool: `./velnox.sh`
2. **Access** the interface at `http://localhost:8080`
3. **Interact** with the Assistant UI (no manual location activation required)
4. **Collect** data from generated `data.txt` and `saved.ip.txt` files

## Technical Output
| Data Category       | Collected Information                          |
|---------------------|-----------------------------------------------|
| **Device**          | Model, CPU cores, screen dimensions, local time |
| **OS Profile**      | Distro, version, kernel details               |
| **Network**         | Public IP, ISP name, IP geolocation (city, region, zip, lat/lon) |
| **GPS**             | Latitude/longitude + map links (only if permission granted) |
| **Browser**         | Type, version, user-agent string             |

All collected data is appended server-side to `data.txt` via `webhook.php`.

## Legal & Ethical Compliance
- **Authorized Use Only**: Velnox must be used with explicit written consent from the system owner
- **Personal Data**: Collected IPs and location data may constitute personal information under privacy laws (e.g., GDPR) — handle stored output accordingly
- **Audit Trail**: All data collection activities are logged in terminal output
- **Scope Limitation**: Not intended for law enforcement surveillance or covert monitoring

> **Educational Disclaimer:** This tool is provided solely for cybersecurity education, research, and authorized penetration testing. The developers and contributors assume no liability for misuse, misappropriation, or legal consequences resulting from unauthorized use. Users are solely responsible for ensuring compliance with all applicable laws and regulations.

## Project Details

| Attribute         | Value                                                        |
|-------------------|--------------------------------------------------------------|
| **Tool Name**     | Velnox [♅]                                                    |
| **Version**       | 0.2                                                          |
| **Author**        | ANZOX                                                         |
| **License**       | GNU General Public License v3.0 (GPL-3.0)                    |
| **Language**      | Bash, PHP, JavaScript, HTML/CSS                              |
| **Requirements**  | PHP >= 7.x, wget (for cloudflared tunnel download)           |
| **Tunneling**     | Cloudflared (auto-downloaded) or localhost:8080              |
| **Platform**      | Linux (Debian/Ubuntu), Android (Termux)                      |
| **Output Files**  | `data.txt`, `saved.ip.txt`, `targetreport.txt`               |
| **Repository**    | Velnox official release                                      |

### Credits
- **Developed & Maintained by**: ANZOX
- **Licensed under**: GPL-3.0 — see [LICENSE](LICENSE)

**Note:** Always consult local laws before conducting security testing. Improper use may violate privacy statutes or computer misuse acts.
