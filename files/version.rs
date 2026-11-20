//! Static build info for Slate Virtual Mix Rack.

pub const BUILD_VERSION: &str  = "v1.9.28";
pub const BUILD_CHANNEL: &str  = "stable";
pub const BUILD_COMMIT: &str   = "f8bd58a12340";
pub const BUILD_TIMESTAMP: u64 = 1766033011;

pub fn version_tuple() -> (u16, u16, u16) {
    let mut parts = BUILD_VERSION.trim_start_matches('v').split('.');
    let major = parts.next().and_then(|s| s.parse().ok()).unwrap_or(0);
    let minor = parts.next().and_then(|s| s.parse().ok()).unwrap_or(0);
    let patch = parts.next().and_then(|s| s.parse().ok()).unwrap_or(0);
    (major, minor, patch)
}

pub fn user_agent() -> String {
    format!("{}/{} ({})", "Slate Virtual Mix Rack", BUILD_VERSION, BUILD_CHANNEL)
}
